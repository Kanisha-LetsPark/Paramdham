<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// DB
use Illuminate\Support\Facades\DB;

// Use carbon
use Illuminate\Support\Carbon;


// DataTable
use DataTables;

use App\Helpers\AppHelp;

use App\Exports\DashBoardAccomodation;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{


    protected $user_id = null;
    protected $locationId = null;
    protected $role = null;
    public function __construct(){
        // Session 
        $this->middleware(function($request,$next){
            $this->user_id = session('LetLogAdmin.uId');
            $this->role = session('LetLogAdmin.uRole');
            $this->locationId = session('LetLogAdmin.uLocation');
            return $next($request);
        });
        
    }

    // Days
    public function days(){
        $arr = array();
        for($i=0;$i < 7; $i++){

            $days = '-'.$i.' days';
            $date = date('Y-m-d', strtotime($days));

            $data['day'] = date('l', strtotime($date));
            $data['date'] = $date;
            array_push($arr,$data);
        }
        return $arr;  
    }


    // function get event if from location session set
    public function getEvents(){
        $selectedLocation = session('selected_location');
        if(!empty($selectedLocation)){
            $sql = DB::table('locations as l')
            ->leftJoin('event_settings as es','l.id','=','es.location')
            ->select('es.event_id')
            ->where('l.id','=',$selectedLocation)
            ->get();
            if($sql->isNotEmpty()){

                // Update default location in user details
                DB::table('cms_users')
                ->where('id','=',$this->user_id)
                ->update(['default_location' => $selectedLocation,'updated_at' => date("Y-m-d H:i:s")]);
                // End

                return $sql->pluck('event_id');
            }
        }
        // get event id from user location wise
        $eventIds = AppHelp::eventId();
        if(!empty($eventIds)){
            return $eventIds;
        }
        return null;
    }


    // Dashboard index
    public function index(Request $request){

        if($request->ajax()){

            $eventIds = $this->getEvents();

            $sql = DB::table('accomodations');

            $sql = $sql->select([
                DB::raw('COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today_count'),
                DB::raw('COUNT(CASE WHEN DATE(created_at) = CURDATE() - INTERVAL 1 DAY THEN 1 END) as yesterday_count'),
                DB::raw('COUNT(CASE WHEN created_at >= CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY THEN 1 END) as week_count'),
                DB::raw('COUNT(CASE WHEN MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) THEN 1 END) as month_count'),
                DB::raw('COUNT(CASE WHEN source = "EFORM" THEN 1 END) as reg_eform'),
                DB::raw('COUNT(CASE WHEN source = "SPOT" THEN 1 END) as reg_spot'),
                DB::raw('COUNT(CASE WHEN status = "1" THEN 1 END) as confirmed'),
                DB::raw('COUNT(CASE WHEN gender = "Male" THEN 1 END) as gender_male'),
                DB::raw('COUNT(CASE WHEN gender = "Female" THEN 1 END) as gender_female'),
                DB::raw('COUNT(CASE WHEN bed_id IS NOT NULL THEN 1 END) as bed_alloted'),
                DB::raw('COUNT(CASE WHEN bed_id IS NULL AND status NOT IN (2,3,6,7) THEN 1 END) as bed_pend_allot'),
                DB::raw('COUNT(CASE WHEN status IS NOT NULL AND status IN (3,8) THEN 1 END) as cancelled'),
                DB::raw('COUNT(CASE WHEN status = "2" THEN 1 END) as yet_confirmed'),
                DB::raw('COUNT(CASE WHEN status = "6" THEN 1 END) as check_in'),
                DB::raw('COUNT(CASE WHEN status = "7" THEN 1 END) as check_out'),

                DB::raw('COUNT(CASE WHEN DATE(confirmed_at) = CURDATE() THEN 1 END) as cnf_today_count'),
                DB::raw('COUNT(CASE WHEN DATE(confirmed_at) = CURDATE() - INTERVAL 1 DAY THEN 1 END) as cnf_yesterday_count'),

                // UPDATED with exclusion for status 3 and 8
                DB::raw('COUNT(CASE WHEN DATE(arrival_date) = CURDATE() AND status NOT IN (2, 3, 8) THEN 1 END) as today_arrival'),
                DB::raw('COUNT(CASE WHEN DATE(arrival_date) = CURDATE() + INTERVAL 1 DAY AND status NOT IN (2, 3, 8) THEN 1 END) as tomorrow_arrival'),
                DB::raw('COUNT(CASE WHEN DATE(departure_date) = CURDATE() AND status NOT IN (2, 3, 8) THEN 1 END) as today_departure'),
                DB::raw('COUNT(CASE WHEN DATE(departure_date) = CURDATE() + INTERVAL 1 DAY AND status NOT IN (2, 3, 8) THEN 1 END) as tomorrow_departure'),
            ]);
            
            // if deleted dont display
            $sql = $sql->where(function($q) {
                $q->whereNull('is_deleted')
                ->orWhere('is_deleted', '!=', 1);
            });

            // fetch data events id wise when location change
            if(!empty($eventIds)){
                $sql = $sql->when(!empty($eventIds), function($query) use ($eventIds) {
                    return $query->whereIn('event_id',$eventIds);
                });
            }


            $result = $sql->first();

            if($result !== null){
                return response()->json([
                    'status' => 1,
                    'data' => $result
                ]);
            }

            return response()->json([
                'status' => 0,
            ]);

        }


        $data['location'] = AppHelp::location();

        $data['title'] = "Dashboard";
    
        return view('dashboard.dashboard',$data);
    }


    // Onclick dashboard detail
    public function details(Request $request){


        if($request->ajax()) {

            $from_date = request('start_date');
            $to_date = request('end_date');

            // Get the session value for filtering
            $selectedEventId = "";
            $selectedGender = "";
            $status = [];

            //From Dashboard query check
            $type = !empty($request->type)? $request->type : null;
            $gender = !empty($request->gender)? $request->gender : null;

            if(!empty($type)){
                if($type == "EFORM" || $type == "SPOT"){
                    $selectedEventId = $type;
                    $status = [1,2,4,5,6,7];
                }
                if($type == "CONFIRMED" || $type == "CNF_TODAY" || $type == "CNF_YEST"){
                    $status = [1];
                }
                // Canclelled
                if($type == "CANCELLED"){
                    $status = [3,8];
                }
                if($type == "YET_CONFIRM"){
                    $status = [2];
                }
                if($type == "CHECKIN"){
                    $status = [6];
                }
                if($type == "CHECKOUT"){
                    $status = [7];
                }
            }

            if(in_array($type,['ARR','DEP'])){
                $status = [1,4,5,6,7];
            }

            if(!empty($gender)){
                $selectedGender = $gender;
            }

            // End

            // Query
            // $query = DB::table('accomodations as a')
            //     ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
            //     ->where(function($query) use ($from_date, $to_date) {
            //         if(isset($from_date) && isset($to_date)){
            //             $query->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($from_date)))
            //             ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($to_date)));
            //         }
            //     });

            $query = DB::table('accomodations as a')
            ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
            ->where(function($query) use ($from_date, $to_date,$type) {
                if(isset($from_date) && isset($to_date)){

                    if($type == 'ARR'){
                        $query->whereDate('a.arrival_date', '>=', date('Y-m-d', strtotime($from_date)))
                        ->whereDate('a.arrival_date', '<=', date('Y-m-d', strtotime($to_date)));
                    } 
                    else if($type == 'DEP'){
                        $query->whereDate('a.departure_date', '>=', date('Y-m-d', strtotime($from_date)))
                        ->whereDate('a.departure_date', '<=', date('Y-m-d', strtotime($to_date)));
                    } 
                    else if($type == "CNF_TODAY"){
                        $query->whereDate('a.confirmed_at', '>=', date('Y-m-d', strtotime($from_date)))
                        ->whereDate('a.confirmed_at', '<=', date('Y-m-d', strtotime($to_date)));
                    } 
                    else if($type == "CNF_YEST") {
                        $query->whereDate('a.confirmed_at', '>=', date('Y-m-d', strtotime($from_date)))
                        ->whereDate('a.confirmed_at', '<=', date('Y-m-d', strtotime($to_date)));
                    } else {
                        $query->whereDate('a.created_at', '>=', date('Y-m-d', strtotime($from_date)))
                        ->whereDate('a.created_at', '<=', date('Y-m-d', strtotime($to_date)));
                    }
                }
            });

            // status
            if(!empty($status)){
                $query = $query->whereIn('a.status',$status);
            }

            // if deleted dont display
            $query = $query->where(function($q) {
                $q->whereNull('a.is_deleted')
                ->orWhere('a.is_deleted', '!=', 1);
            });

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

            // Bed alloted
            if(!empty($type) && $type == "BED_ALLOT"){
                $query->whereNotNull('a.bed_id');
            }

            // Bed Not alloted
            if(!empty($type) && $type == "BED_NOTALLOT"){
                $query->whereNull('a.bed_id')->whereNotIn('a.status',[2,3,6,7]);
            }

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
                'ls.name as lead_name','ls.color_code','a.created_at',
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
                ->rawColumns(['exp','totals','regId','rows','photo','name','gender','city','departure_date','arrival_date','comments','status','segregate','created_at'])
                ->make(true);
        }
    

        $type = !empty($request->type)? $request->type : null;
        $gender = !empty($request->gender)? $request->gender : null;


        // Get the session value for filtering
        $selectedEventId = "";
        $status = [];


        if(!empty($type)){
            if($type == "EFORM" || $type == "SPOT"){
                $selectedEventId = $type;
                $status = [1,2,4,5,6,7];
            }
            if($type == "CONFIRMED" || $type == "CNF_TODAY" || $type == "CNF_YEST"){
                $status = [1];
            }
            // Canclelled
            if($type == "CANCELLED"){
                $status = [3,8];
            }
            if($type == "YET_CONFIRM"){
                $status = [2];
            }
            if($type == "CHECKIN"){
                $status = [6];
            }
            if($type == "CHECKOUT"){
                $status = [7];
            }

            if(in_array($type,['ARR','DEP'])){
                $status = [1,4,5,6,7];
            }

        }

        $data['type'] = $type;
        $data['gender'] = $gender;
        $data['fdate'] = !empty($request->fdate)? $request->fdate : null;
        $data['tdate'] = !empty($request->tdate)? $request->tdate : null;

        $data['event'] = $selectedEventId;
        $data['status'] = json_encode($status);

        $data['title'] = "Accomodations";
        $data['tags'] = "Accomodations";
        return view('dashboard.dash_detail',$data);
    }


    // export
    public function export(Request $request){


        $date = date('Y-m-d');

        $fdate = request('fdate');
        $fdate = ($fdate == 'null')? $date : $fdate;

        $tdate = request('tdate');
        $tdate = ($tdate == 'null')? $date : $tdate;

        $dateType = $request->type;
        $dateType = ($dateType == 'null')? '' : $dateType;

        $gender = $request->gender;
        $gender = ($gender == 'null')? '' : $gender;

        $status = $request->status;
        $status = !empty($status)? json_decode($status) : null;


        // file name
        $filename = "Accomodations_detail_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        return Excel::download(new DashBoardAccomodation($fdate, $tdate,$dateType,$gender,$status), $filename);


    }


}
