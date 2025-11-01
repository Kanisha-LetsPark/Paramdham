<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;

use App\Exports\CheckInCheckOut;
use Maatwebsite\Excel\Facades\Excel;

class CheckedOutController extends Controller
{
    

    protected $user_id = null;
    public function __construct(){
        $this->middleware('permission:Checked-Out', ['only' => ['index']]);
        $this->middleware('permission:Checked-Out', ['only' => ['create','store']]);
        $this->middleware('permission:Checked-Out', ['only' => ['edit','update']]);
        $this->middleware('permission:Checked-Out', ['only' => ['destroy']]);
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

            // status
            $query = $query->whereIn('a.status',[7]);
            
            $query = $query->where('es.status',1);

            if ($request->filled('guest_id')) {
                $query->where('a.id', $request->guest_id);
            }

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

            $data =  $query->orderBy('a.checkout_at','desc')
                ->select('a.id','a.reg_id','a.event_id','a.source','a.photo','a.fname','a.lname',
                'a.gender','a.age','a.mobile','a.address','a.address1','a.city','a.state','a.zipcode',
                'a.accomodation','a.arrival_date','a.departure_date','a.comments','a.status','a.segregate',
                'ls.name as lead_name','ls.color_code','a.created_at','b.name as build_name','r.name as room_name',
                'bed.name as bed_name','es.event_short_code','a.association','a.checkin_at','a.checkout_at'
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
                ->addColumn('checkin_at', function($row){
                    if($row->checkin_at){
                        return date('Y-m-d H:i:s A', strtotime($row->checkin_at));
                    }else{
                        return '-';
                    }
                })
                ->addColumn('checkout_at', function($row){
                    if($row->checkout_at){
                        return date('Y-m-d H:i:s A', strtotime($row->checkout_at));
                    }else{
                        return '-';
                    }
                })
                ->addColumn('comments', function($row){
                    return $row->comments;
                })
                ->rawColumns(['exp','totals','regId','rows','photo','name','gender','city','departure_date','arrival_date','checkin_at','checkout_at','comments','status','segregate','created_at','bed_room'])
                ->make(true);
        }
    

        $data['status'] = AppHelp::status();
        
        $data['segregate'] = AppHelp::types();

        $data['events'] = AppHelp::events();

        $data['buildings'] = AppHelp::buildings();

        $data['title'] = "Checked Out";
        $data['tags'] = "Checked Out List";

        $data['guest_id'] = $request->guest_id ?? null;

        return view('accomodations.checked_out',$data);
    }

    // export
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
        $checkDataExist = $checkDataExist->whereIn('a.status',[7]);
        $checkDataExist = $checkDataExist->get();
        if($checkDataExist->isEmpty()){
            return back()->with('warn',"Data From $fdate To $tdate is not available");
        }
        // End

        // file name
        $filename = "Checked_out_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        $statusId = [7];

        return Excel::download(new CheckInCheckOut($fdate, $tdate,$dateType,$statusId), $filename);


    }



}
