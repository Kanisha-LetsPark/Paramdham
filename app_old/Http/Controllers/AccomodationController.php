<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;

use App\Exports\Accomodation;
use Maatwebsite\Excel\Facades\Excel;

class AccomodationController extends Controller
{
    

    public function __construct(){
        $this->middleware('permission:Accomodations', ['only' => ['index']]);
        $this->middleware('permission:Accomodations', ['only' => ['create','store']]);
        $this->middleware('permission:Accomodations', ['only' => ['edit','update']]);
        $this->middleware('permission:Accomodations', ['only' => ['destroy']]);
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

            // Query
            $query = DB::table('accomodations as a')
                ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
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
            // $query = $query->whereIn('a.status',[1,2,3]);
            $query = $query->where(function ($query) {
                $query->whereIn('a.status', [1, 2, 3])
                      ->orWhereNull('a.status');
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
    

        $data['status'] = AppHelp::status();
        
        $data['segregate'] = AppHelp::types();

        $data['events'] = AppHelp::events();

        $data['buildings'] = AppHelp::buildings();

        $data['type'] = !empty($request->type)? $request->type : null;
        $data['gender'] = !empty($request->gender)? $request->gender : null;
        $data['fdate'] = !empty($request->fdate)? $request->fdate : null;
        $data['tdate'] = !empty($request->tdate)? $request->tdate : null;

        $data['title'] = "Accomodations";
        $data['tags'] = "Accomodations List";
        return view('accomodations.index',$data);
    }


    // get details date wise
    public function moreData(Request $request){

        if($request->ajax()){

            $id = $request->id;

            $sql = DB::table('accomodations as a')
            ->where('a.id','=',$id)
            ->select([
                'a.id',
                DB::raw('IFNULL(a.association, "") as association'),
                DB::raw('IFNULL(a.member, "") as member'),
                DB::raw('IFNULL(a.agency_name, "") as agency_name'),
                DB::raw('IFNULL(a.visit_purpose, "") as visit_purpose'),
                DB::raw('IFNULL(a.duration, "") as duration'),
                DB::raw('IFNULL(a.reference, "") as reference'),
                DB::raw('IFNULL(a.address, "") as address'),
                DB::raw('IFNULL(a.address1, "") as address1'),
                DB::raw('IFNULL(a.city, "") as city'),
                DB::raw('IFNULL(a.state, "") as state'),
                DB::raw('IFNULL(a.zipcode, "") as zipcode'),
                DB::raw('IFNULL(a.participated, "") as participated'),
                DB::raw('IFNULL(a.expected, "") as expected'),
                DB::raw('IFNULL(a.specific_learn, "") as specific_learn'),
                DB::raw('IFNULL(a.emobile, "") as emobile'),
                DB::raw('IFNULL(a.relationship, "") as relationship'),
                DB::raw('IFNULL(a.email, "") as email'),
                DB::raw('IFNULL(a.marital, "") as marital'),
                DB::raw('IFNULL(a.education, "") as education'),
                DB::raw('IFNULL(a.occupation, "") as occupation'),
                DB::raw('IFNULL(a.reg_type,"") as reg_type'),
                DB::raw('IFNULL(a.studied,"") as studied'),
                DB::raw('IFNULL(a.part_sadhana,"") as part_sadhana'),
                DB::raw('IFNULL(a.goal_sadhana,"") as goal_sadhana'),
                DB::raw('IFNULL(a.designation,"") as designation'),
                DB::raw('IFNULL(a.zone_center,"") as zone_center'),
                DB::raw('IFNULL(a.sanidhya_before,"") as sanidhya_before'),
                DB::raw('IFNULL(a.sangh_name,"") as sangh_name'),
                DB::raw('IFNULL(a.tap_sadhana,"") as tap_sadhana'),

                DB::raw('IFNULL(a.name_dlaw,"") as name_dlaw'),
                DB::raw('IFNULL(a.name_inlaw,"") as name_inlaw'),
                DB::raw('IFNULL(a.photo_dlaw,"") as photo_dlaw'),
                DB::raw('IFNULL(a.photo_inlaw,"") as photo_inlaw'),
                DB::raw('IFNULL(a.mobile_dlaw,"") as mobile_dlaw'),
                DB::raw('IFNULL(a.mobile_inlaw,"") as mobile_inlaw'),

            ])
            ->get();

            if($sql->isNotEmpty()){

                $data = [];

                foreach ($sql as $key => $val) {
                    $val->photo_dlaw = asset('register/photo/'.$val->photo_dlaw);
                    $val->photo_inlaw = asset('register/photo/'.$val->photo_inlaw);
                    array_push($data,$val);
                }

                return response()->json([
                    'status' => 1,
                    'data' => $data
                ]);
            }

            return response()->json([
                'status' => 0,
            ]);

        }

    }


    public function comments(Request $request){

        if($request->ajax()){

            $id = $request->input('id');
            $field = $request->input('field');
            $value = $request->input('value');
    
            DB::table('accomodations as a')
            ->where('id','=',$id)
            ->update([
                'comments' => $value,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // logs
            AppHelp::log($id,'Update','comment',['comments' => $value]);

            return response()->json([
                'status' => 1
            ]);

        }
    }


    // export
    public function exportAccomodations(Request $request){

        $date = date('Y-m-d');

        $fdate = request('fdate');
        $fdate = ($fdate == 'null')? $date : $fdate;

        $tdate = request('tdate');
        $tdate = ($tdate == 'null')? $date : $tdate;

        // $user_id = $request->user_id;
        // $user_id = ($user_id == 'null')? null : $user_id;

        // $status = $request->status;
        // $status = ($status == 'null')? null : $status;

        // If no data exist
        $checkDataExist = DB::table('accomodations as a');
        $checkDataExist = $checkDataExist->select('a.id');
        $checkDataExist = $checkDataExist->whereDate('a.created_at','>=',date('Y-m-d',strtotime($fdate)));
        $checkDataExist = $checkDataExist->whereDate('a.created_at','<=',date('Y-m-d',strtotime($tdate)));
        $checkDataExist = $checkDataExist->get();
        if($checkDataExist->isEmpty()){
            return back()->with('warn',"Data From $fdate To $tdate is not available");
        }
        // End

        // file name
        $filename = "Accomodations_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        return Excel::download(new Accomodation($fdate, $tdate), $filename);


    }


    // status update
    public function statusUpdate(Request $request){

        if($request->ajax()){

            $status = $request->status;
            $rowId = $request->rowId;

            $sql = DB::table('accomodations as a')
                ->whereIn('id',$rowId)
                ->update([
                    'status' => $status,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                
                // logs
                $s = AppHelp::status($status);
                $name = !empty($s['name'])? $s['name'] : '';
                AppHelp::log($rowId,'Update','status',['status' => $name]);

            if($sql){

                return response()->json([
                    'status' => 1,
                    'message' => 'Status updated successfully'
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);
        }

    }


    // leads update
    public function segregateUpdate(Request $request){

        if($request->ajax()){

            $segregate = $request->segregate;
            $rowId = $request->rowId;

            $sql = DB::table('accomodations as a')
                ->whereIn('id',$rowId)
                ->update([
                    'segregate' => $segregate,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            if($sql){

                // logs
                $leadName = AppHelp::leadName($segregate);
                AppHelp::log($rowId,'Update','Taged',['taged' => $leadName]);

                return response()->json([
                    'status' => 1,
                    'message' => 'Segregation Leads updated successfully'
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);
        }

    }




}
