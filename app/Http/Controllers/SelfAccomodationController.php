<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;
use App\Helpers\WhatsApp;

use App\Exports\SelfAccomodation;
use Maatwebsite\Excel\Facades\Excel;

class SelfAccomodationController extends Controller
{
    

    protected $user_id = null;
    public function __construct(){
        $this->middleware('permission:SelfAccomodations', ['only' => ['index']]);
        $this->middleware('permission:SelfAccomodations', ['only' => ['create','store']]);
        $this->middleware('permission:SelfAccomodations', ['only' => ['edit','update']]);
        $this->middleware('permission:SelfAccomodations', ['only' => ['destroy']]);
        $this->middleware(function($request,$next){
            $this->user_id = session('LetLogAdmin.uId');
            return $next($request);
        });
    }

    

    
    // Details
    public function index(Request $request){

        if($request->ajax()) {

            $from_date = request('start_date');
            $to_date = request('end_date');
            $date_type = request('date_type');

            // Get the session value for filtering
            $selectedEventId = session('selected_event_id');
            $selectedGender = session('selected_gender');
            $selectedLeads = session('selected_leads');
            $selectedAccom = session('selected_accom');
            $selectedStatus = session('selected_status');

            // Query
            $query = DB::table('accomodations as a')
                ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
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
       
            // status confrimed(1) and Approved (5)
            $query = $query->where(function ($query) {
                $query->whereIn('a.status', [1, 5])
                      ->orWhereNull('a.status');
            });
            // accomodation
            $query = $query->where('a.accomodation','!=','Required');
            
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

            if ($request->filled('guest_id')) {
                $query->where('a.id', $request->guest_id);
            }
            
            // status filter
            $query = $query->when(!empty($selectedStatus), function($query) use ($selectedStatus) {
                return $query->where('a.status', $selectedStatus);
            });

            // if deleted dont display
            $query = $query->where(function($q) {
                $q->whereNull('a.is_deleted')
                ->orWhere('a.is_deleted', '!=', 1);
            });

            // event records user location wise
            $eventIds = AppHelp::eventId();
            if(!empty($eventIds)){
                $query = $query->whereIn('a.event_id',$eventIds);
            }

            $totalRecords = $query->count();

            $data =  $query->orderBy('a.id','desc')
                ->select('a.id','a.reg_id','a.event_id','a.source','a.photo','a.fname','a.lname',
                'a.gender','a.age','a.mobile','a.address','a.address1','a.city','a.state','a.zipcode',
                'a.accomodation','a.arrival_date','a.departure_date','a.comments','a.status','a.segregate',
                'ls.name as lead_name','ls.color_code','a.created_at','es.event_short_code','a.association',
                DB::raw('DATEDIFF(a.departure_date, a.arrival_date) + 1 as stay_days'),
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

                    $required = ($row->accomodation == 'Required')? '<i class="icon-home7 text-success"></i>' : '';

                    if(is_numeric($row->status)){
                        $s = AppHelp::status($row->status);
                        $color = !empty($s['color'])? $s['color'] : '';
                        $name = !empty($s['name'])? $s['name'] : '';
                        return '<strong style="color:'.$color.';">'.$name.'</strong><br>' .$required;
                    }
                    return '';
                })
                ->addColumn('segregate', function($row){
                    return '<span style="background-color:'.$row->color_code.';color:#fff;padding:2px;border-radius:2px;">'.$row->lead_name.'<span>';
                })
                ->addColumn('photo', function($row){
                    return "<img src=".asset('register/photo/'.$row->photo)." alt='Photo' class='img-responsive' style='max-width:50px;' />";
                })
                ->addColumn('name', function($row){
                    $full_name = $row->fname.' '.$row->lname;
                    return '<a href="'.route('acc_edit',['id' => $row->id,'name' => $full_name,'regId' => $row->reg_id]).'" style="color: black;">'.$full_name.'</a>';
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
                ->addColumn('wa_logs', function($row){
                    return '<span class="badge bg-success text-white view-logs-btn" style="cursor:pointer;" 
                                data-id="'.$row->id.'" 
                                data-name="'.$row->fname.' '.$row->lname.'">
                                <i class="fa fa-whatsapp"></i>
                            </span>';
                })
                ->addColumn('comments', function($row){
                    return $row->comments;
                })
                ->rawColumns(['exp','totals','regId','rows','photo','name','gender','city','departure_date','arrival_date','comments','status','segregate','created_at','wa_logs'])
                ->make(true);
        }
    

        $data['status'] = AppHelp::status();
        
        $data['segregate'] = AppHelp::types();

        $data['events'] = AppHelp::events();

        $data['buildings'] = AppHelp::buildings();

        $data['type'] = !empty($request->type)? $request->type : null;
        $data['gender'] = !empty($request->gender)? $request->gender : null;
        $data['fdate'] = !empty($request->fdate)? $request->fdate : null;
        $data['tdate'] = !empty($request->tdate)? $request->tdate : null;

        $data['guest_id'] = $request->guest_id ?? null;

        $data['title'] = "Self-Accomodations";
        $data['tags'] = "Self-Accomodations List";
        return view('accomodations.self_accomodation_index',$data);
    }




    // export
    public function exportAccomodations(Request $request){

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

        // accomodation
        $checkDataExist = $checkDataExist->where('a.accomodation','!=','Required');
        // status filter
        $checkDataExist = $checkDataExist->whereIn('a.status', [1, 5]);

        if($dateType == 'ARR'){
            $checkDataExist->whereDate('a.arrival_date', '>=', date('Y-m-d', strtotime($fdate)))
            ->whereDate('a.arrival_date', '<=', date('Y-m-d', strtotime($tdate)));
        } 
        else if($dateType == 'DEP'){
            $checkDataExist->whereDate('a.departure_date', '>=', date('Y-m-d', strtotime($fdate)))
            ->whereDate('a.departure_date', '<=', date('Y-m-d', strtotime($tdate)));
        } else {
            $checkDataExist->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($fdate)))
            ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($tdate)));
        }

        $checkDataExist = $checkDataExist->get();

        if($checkDataExist->isEmpty()){
            return back()->with('warn',"Data From $fdate To $tdate is not available");
        }
        // End

        // file name
        $filename = "SelfAccomodations_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        return Excel::download(new SelfAccomodation($fdate, $tdate,$dateType), $filename);


    }

    public function accStatusUpdate(Request $request)
    {
        $ids = $request->rowId;
        $status = $request->status;

        if (empty($ids)) {
            return response()->json(['status' => 0, 'message' => 'No records selected.']);
        }

        try {
            DB::table('accomodations')
                ->whereIn('id', $ids)
                ->update(['status' => $status]);

            return response()->json(['status' => 1, 'message' => 'Status updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }


}
