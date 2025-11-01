<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;
use App\Helpers\WhatsApp;
use App\Exports\CheckInCheckOut;
use Maatwebsite\Excel\Facades\Excel;

class ApprovalController extends Controller
{
    

    protected $user_id = null;
    public function __construct(){
        $this->middleware('permission:Approval', ['only' => ['index']]);
        $this->middleware('permission:Approval', ['only' => ['create','store']]);
        $this->middleware('permission:Approval', ['only' => ['edit','update']]);
        $this->middleware('permission:Approval', ['only' => ['destroy']]);
        $this->middleware(function($request,$next){
            $this->user_id = session('LetLogAdmin.uId');
            return $next($request);
        });
    }


    public function index(Request $request){


        if($request->ajax()) {

            $from_date = request('start_date');
            $to_date = request('end_date');
            $date_type = request('date_type');


            // Get the session value for filtering
            $selectedEventId = session('selected_event_id');
            $selectedGender = session('selected_gender');
            $selectedLeads = session('selected_leads');

        
            // Query
            $query = DB::table('accomodations as a')
                ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
                ->leftJoin('buildings as b','a.building_id','=','b.id')
                ->leftJoin('rooms as r','a.room_id','=','r.id')
                ->leftJoin('beds as bed','a.bed_id','=','bed.id')
                ->leftJoin('event_settings as es','a.event_id','=','es.event_id')
                ->where(function($query) use ($from_date, $to_date,$date_type) {
                    if(isset($from_date) && isset($to_date)){

                        if($date_type == 'ARR'){
                            $query->whereDate('a.arrival_date', '>=', date('Y-m-d', strtotime($from_date)))
                            ->whereDate('a.arrival_date', '<=', date('Y-m-d', strtotime($to_date)));
                        } 
                        else if($date_type == 'DEP'){
                            $query->whereDate('a.departure_date', '>=', date('Y-m-d', strtotime($from_date)))
                            ->whereDate('a.departure_date', '<=', date('Y-m-d', strtotime($to_date)));
                        } else {
                            $query->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($from_date)))
                            ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($to_date)));
                        }
                    }
                    // else {
                    //     $query->whereDate('a.created_at', '=', date('Y-m-d'));
                    // }
                });
            if ($request->filled('guest_id')) {
                $query->where('a.id', $request->guest_id);
            }
            // status
            $query = $query->whereIn('a.status',[4]);

            $query = $query->where('es.status',1);
            
            // Filter 
            $query = $query->when(!empty($selectedEventId), function($query) use ($selectedEventId) {
                if (is_numeric($selectedEventId)) {
                    return $query->where('a.event_id', $selectedEventId);
                } else {
                    return $query->where('a.source', $selectedEventId);
                }
            });

            // gender
            $query = $query->when(!empty($selectedGender), function($query) use ($selectedGender) {
                return $query->where('a.gender', $selectedGender);
            });

            // Leads
            $query = $query->when(!empty($selectedLeads), function($query) use ($selectedLeads) {
                return $query->where('a.segregate', $selectedLeads);
            });

            // event records user location wise
            $eventIds = AppHelp::eventId();
            if(!empty($eventIds)){
                $query = $query->whereIn('a.event_id',$eventIds);
            }

            $totalRecords = $query->count();

            $data =  $query->orderBy('a.id','asc')
                ->select('a.id','a.reg_id','a.event_id','a.source','a.photo','a.fname','a.lname',
                'a.gender','a.age','a.mobile','a.address','a.address1','a.city','a.state','a.zipcode',
                'a.accomodation','a.arrival_date','a.departure_date','a.comments','a.status','a.segregate','a.is_re_allocated',
                'ls.name as lead_name','ls.color_code','a.created_at','b.name as build_name','r.name as room_name',
                'bed.name as bed_name','es.event_short_code','a.association',
                )
                ->get();
        
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('exp', function($row){
                    return '<span><i class="icon-plus-circle2 text-success"></i></span>';
                })
                ->addColumn('totals', function($row) use($totalRecords){
                    return $totalRecords;
                })
                ->addColumn('regId', function($row){
                    return (($row->source == 'EFORM')? '<i class="icon-link text-success"></i>  ' : '<i class="icon-file-text text-warning"></i>  ') . $row->reg_id;
                })
                ->addColumn('rows', function($row){
                    return '<input type="checkbox" class="row-checkbox" value='.$row->id.'>';
                })
                ->addColumn('status', function($row){

                
                    if(is_numeric($row->status)){
                        $s = AppHelp::status($row->status);
                        $color = !empty($s['color'])? $s['color'] : '';
                        $name = !empty($s['name'])? $s['name'] : '';
                        $name = ($row->status == 4 && $row->is_re_allocated == 1)? "Re-Allocate" : $name;
                        $color = ($row->is_re_allocated == 1)? "#c58101" : $color;
                        return '<strong style="color:'.$color.';">'.$name.'</strong>';
                    }
                    return '';
                })
                ->addColumn('bed_room', function($row){
                    $text = $row->room_name.' - '.$row->bed_name;
                    return '<strong>'.$row->build_name.'</strong><br>'.$text;
                })
                ->addColumn('segregate', function($row){
                    return '<span style="background-color:'.$row->color_code.';color:#fff;padding:2px;border-radius:2px;">'.$row->lead_name.'<span>';
                })
                ->addColumn('photo', function($row){
                    return "<img src=".asset('register/photo/'.$row->photo)." alt='Photo' class='img-responsive' style='max-width:50px;' />";
                })
                ->addColumn('name', function($row){
                    return $row->fname.' '.$row->lname;
                })
                ->addColumn('city', function($row){
                    return $row->city;
                })
                ->addColumn('arrival_date', function($row){
                    return date('Y-m-d H:i:s A', strtotime($row->arrival_date));
                })
                ->addColumn('departure_date', function($row){
                    return date('Y-m-d H:i:s A', strtotime($row->departure_date));
                })
                ->addColumn('created_at', function($row){
                    return date('Y-m-d H:i:s A', strtotime($row->created_at));
                })
                ->addColumn('comments', function($row){
                    return $row->comments;
                })
                ->addColumn('wa_logs', function($row){
                    return '<span class="badge bg-success text-white view-logs-btn" style="cursor:pointer;" 
                                data-id="'.$row->id.'" 
                                data-name="'.$row->fname.' '.$row->lname.'">
                                <i class="fa fa-whatsapp"></i>
                            </span>';
                })
                ->rawColumns(['exp','totals','regId','rows','photo','name','gender','city','departure_date','arrival_date','comments','status','segregate','created_at','bed_room','wa_logs'])
                ->make(true);
        }
    

        $data['status'] = AppHelp::status();
        
        $data['segregate'] = AppHelp::types();

        $data['events'] = AppHelp::events();

        $data['buildings'] = AppHelp::buildings();
        
        $data['guest_id'] = $request->guest_id ?? null;

        $data['title'] = "Allocation";
        $data['tags'] = "Allocation List";
        return view('accomodations.approval',$data);
    }

    // checkin
    public function approved(Request $request){

        if($request->ajax()){
            $ids = $request->ids;
            $type = $request->type;

            $time = date('Y-m-d H:i:s');

            if($type == 'approval'){

                $sql = DB::table('accomodations')
                ->whereIn('id',$ids)
                ->update([
                    'status' => 5,
                    'approved_at' => $time,
                    'approved_by' => $this->user_id,
                ]);

                 // logs
                $s = AppHelp::status(5);
                $name = !empty($s['name'])? $s['name'] : '';
                AppHelp::log($ids,'Update','Approved',['status' => $name]);

                if($sql){
                    
                    WhatsApp::roomAllocated($ids);
                                        
                    return response()->json([
                        'status' => 1,
                        'message' => 'Approved successfully'
                    ]);
                }
                return response()->json([
                    'status' => 0,
                    'message' => 'Oops something went wrong!'
                ]);

            }
                        

            if($type == 'cancel'){

                $sql = DB::table('accomodations')
                ->whereIn('id',$ids)
                ->update([
                    'status' => 8,
                    'canceled_alloc_at' => $time,
                    'canceled_alloc_by' => $this->user_id,
                    'building_id' => null,
                    'room_id' => null,
                    'bed_id' => null,
                ]);

                if($sql){
                    return response()->json([
                        'status' => 1,
                        'message' => 'Allocation canceled successfully'
                    ]);
                }

                return response()->json([
                    'status' => 0,
                    'message' => 'Oops something went wrong!'
                ]);

            }


            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);

        }

    }


    public function exports(Request $request){

        $date = date('Y-m-d');

        $fdate = request('fdate');
        $fdate = ($fdate == 'null')? $date : $fdate;

        $tdate = request('tdate');
        $tdate = ($tdate == 'null')? $date : $tdate;

         $dateType = $request->dateType;

        // $user_id = $request->user_id;
        // $user_id = ($user_id == 'null')? null : $user_id;

        // $status = $request->status;
        // $status = ($status == 'null')? null : $status;

        // If no data exist
        $checkDataExist = DB::table('accomodations as a');
        $checkDataExist = $checkDataExist->select('a.id');
        $checkDataExist = $checkDataExist->whereDate('a.created_at','>=',date('Y-m-d',strtotime($fdate)));
        $checkDataExist = $checkDataExist->whereDate('a.created_at','<=',date('Y-m-d',strtotime($tdate)));
        $checkDataExist = $checkDataExist->whereIn('a.status',[4,8]);
        $checkDataExist = $checkDataExist->get();
        if($checkDataExist->isEmpty()){
            return back()->with('warn',"Data From $fdate To $tdate is not available");
        }
        // End

        // file name
        $filename = "Approval_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        $statusId = [4,8];

        return Excel::download(new CheckInCheckOut($fdate, $tdate,$dateType,$statusId), $filename);


    }


}
