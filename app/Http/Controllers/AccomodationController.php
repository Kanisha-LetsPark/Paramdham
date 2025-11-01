<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;
use App\Helpers\WhatsApp;

use App\Exports\Accomodation;
use Maatwebsite\Excel\Facades\Excel;

class AccomodationController extends Controller
{
    

    protected $user_id = null;
    public function __construct(){
        $this->middleware('permission:Accomodations', ['only' => ['index']]);
        $this->middleware('permission:Accomodations', ['only' => ['create','store']]);
        $this->middleware('permission:Accomodations', ['only' => ['edit','update']]);
        $this->middleware('permission:Accomodations', ['only' => ['destroy']]);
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
                ->leftJoin('whatsapp_logs as wa','a.id','=','wa.acc_id')
                ->leftJoin('call_logs as cl', 'a.id', '=', 'cl.guest_id')
                // ->where( 'es.archive', 0)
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
                $query->whereIn('a.status', [1, 2])
                      ->orWhereNull('a.status');
            });
            // // Not show if accomodation value is not Required and status value is 1 
            // $query = $query->where(function ($q) {
            //     $q->where('a.accomodation', '=', 'Required') // keep all 'Required'
            //     ->orWhere('a.status', '!=', 1)             // keep any row not confirmed
            //     ->orWhereNull('a.accomodation')            // keep nulls
            //     ->orWhereNull('a.status');                 // in case status is null
            // });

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

            // accomodation
            $query = $query->when(!empty($selectedAccom), function($query) use ($selectedAccom) {
                return $query->where('a.accomodation', $selectedAccom);
            });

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
                'a.confirmed_at', 'wa.status as waP_status', 'wa.template_name','a.checkout_at','a.checkin_at',
                'cl.id as call_log_id',
                DB::raw('DATEDIFF(a.departure_date, a.arrival_date) + 1 as stay_days'),
                )
                ->get();
        
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('exp', function($row){
                    // Change color if any call log exists
                    $btnColor = !empty($row->call_log_id) ? 'bg-success' : 'bg-primary';

                    return '
                        <span>
                            <i class="icon-plus-circle2 text-success"></i>
                        </span>
                        <span class="badge '.$btnColor.' text-white call-btn" 
                            style="cursor:pointer; margin-left:5px;"
                            data-id="'.$row->id.'" 
                            data-name="'.$row->fname.' '.$row->lname.'">
                            <i class="fa fa-phone"></i>
                        </span>
                    ';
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

                    $cnf = ($row->status == 1 && !empty($row->confirmed_at))? date("d/m/Y h:i A",strtotime($row->confirmed_at)) : '';
                    
                    $required = $cnf.' ' .$required;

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
                ->addColumn('wa_logs', function($row){
                    return '<span class="badge bg-success text-white view-logs-btn" style="cursor:pointer;" 
                                data-id="'.$row->id.'" 
                                data-name="'.$row->fname.' '.$row->lname.'">
                                <i class="fa fa-whatsapp"></i>
                            </span>';
                })
                ->addColumn('created_at', function($row){
                    return date('Y-m-d H:i:s A', strtotime($row->created_at));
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

        $data['title'] = "Accomodations";
        $data['tags'] = "Accomodations List";

        $data['guest_id'] = $request->guest_id ?? null;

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

                DB::raw('IFNULL(a.seva_types,"") as seva_types'),
                DB::raw('IFNULL(a.seva_skills,"") as seva_skills'),
                DB::raw('IFNULL(a.seva_why,"") as seva_why'),

                DB::raw('IFNULL(a.name_dlaw,"") as name_dlaw'),
                DB::raw('IFNULL(a.name_inlaw,"") as name_inlaw'),
                DB::raw('IFNULL(a.photo_dlaw,"") as photo_dlaw'),
                DB::raw('IFNULL(a.photo_inlaw,"") as photo_inlaw'),
                DB::raw('IFNULL(a.mobile_dlaw,"") as mobile_dlaw'),
                DB::raw('IFNULL(a.mobile_inlaw,"") as mobile_inlaw'),
                DB::raw('IFNULL(a.age_dlaw,"") as age_dlaw'),
                DB::raw('IFNULL(a.age_mlaw,"") as age_mlaw'),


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

        $dateType = $request->dateType;

        // $user_id = $request->user_id;
        // $user_id = ($user_id == 'null')? null : $user_id;

        // $status = $request->status;
        // $status = ($status == 'null')? null : $status;

        // If no data exist
        $checkDataExist = DB::table('accomodations as a');
        $checkDataExist = $checkDataExist->select('a.id');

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

        // if deleted dont display
        $checkDataExist = $checkDataExist->where(function($q) {
            $q->whereNull('a.is_deleted')
            ->orWhere('a.is_deleted', '!=', 1);
        });

        $checkDataExist =$checkDataExist->where(function ($query) {
            $query->whereIn('a.status', [1, 2])
                    ->orWhereNull('a.status');
        });

        $checkDataExist = $checkDataExist->get();

        if($checkDataExist->isEmpty()){
            return back()->with('warn',"Data From $fdate To $tdate is not available");
        }
        // End

        // file name
        $filename = "Accomodations_" .strtotime(date('Ymd h:i:s')). ".xlsx";

        return Excel::download(new Accomodation($fdate, $tdate,$dateType), $filename);


    }


    // status update
    public function statusUpdate(Request $request){

        if($request->ajax()){

            $status = $request->status;
            $rowId = $request->rowId;

            $time = date('Y-m-d H:i:s');

            $data = [
                'status' => $status,
                'updated_at' => $time,
            ];

            if($status == 1){
                // If confirmed add this data
                $data = [
                    'status' => $status,
                    'updated_at' => $time,
                    'confirmed_by' => $this->user_id,
                    'confirmed_at' => $time,
                ];
            }

            $sql = DB::table('accomodations as a')
                ->whereIn('id',$rowId)
                ->update($data);

                
                // logs
                $s = AppHelp::status($status);
                $name = !empty($s['name'])? $s['name'] : '';
                AppHelp::log($rowId,'Update','status',['status' => $name]);

            if($sql){

                // Confirmed status [1]
                if($status == 1){
                    WhatsApp::stayApproved($rowId);
                }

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


    // delete
    public function remove(Request $request){

        if ($request->ajax()) {

            $rowId = $request->rowId;

            $sql = DB::table('accomodations')
                ->whereIn('id',$rowId)
                ->update([
                    'is_deleted' => 1,
                    'deleted_by' => $this->user_id,
                    'deleted_at' => date('Y-m-d H:i:s')
                ]);

            // logs
            AppHelp::log($rowId,'Update','Deleted',[]);
                
            if($sql){

                return response()->json([
                    'status' => 1,
                    'message' => 'Deleted successfully'
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);

            // try {
            //     $photos = DB::table('accomodations')
            //         ->whereIn('id', $rowId)
            //         ->pluck('photo');

            //     $allPhotosDeleted = true;

            //     foreach ($photos as $photo) {
            //         if (!empty($photo)) {
            //             $photoPath = public_path('register/photo/' . $photo);
            //             if (file_exists($photoPath)) {
            //                 if (!@unlink($photoPath)) {
            //                     // \Log::warning("Failed to delete photo: $photoPath");
            //                     $allPhotosDeleted = false;
            //                 }
            //             } else {
            //                 // \Log::info("Photo not found: $photoPath");
            //                 // Optional: consider missing file as a failure
            //                 $allPhotosDeleted = false;
            //             }
            //         }
            //     }

            //     if (!$allPhotosDeleted) {
            //         return response()->json([
            //             'status' => 0,
            //             'message' => 'One or more photos could not be deleted. Aborting record deletion.'
            //         ]);
            //     }

            //     $deleted = DB::table('accomodations')->whereIn('id', $rowId)->delete();

            //     if ($deleted) {
            //         return response()->json([
            //             'status' => 1,
            //             'message' => 'Deleted successfully'
            //         ]);
            //     }

            //     return response()->json([
            //         'status' => 0,
            //         'message' => 'No records were deleted'
            //     ]);

            // } catch (\Exception $e) {
            //     // \Log::error('Error deleting accomodation: ' . $e->getMessage());
            //     return response()->json([
            //         'status' => 0,
            //         'message' => 'An error occurred during deletion.'
            //     ]);
            // }
        }

        return response()->json([
            'status' => 0,
            'message' => 'Invalid request'
        ]);
    }


    // edit
    public function edit(Request $request){

        $id = $request->id;
        $name = $request->name;
        $regId = $request->regId;
        $isCheckin = $request->isCheckin ?? 0;

        $sql = DB::table('accomodations')
        ->where('id','=',$id)
        ->first();

        if($sql === null){
            abort(404);
        }

        $data['name'] = $name;
        $data['id'] = $id;
        $data['regId'] = $regId;

        $data['record'] = $sql; 
        
        $data['title'] = "Accomodations";
        $data['tags'] = "Accomodations Edit";

        $data['isCheckin'] = $isCheckin;
        return view('accomodations.acc_edit',$data);

    }

    // update
    public function update(Request $request){

        $request->validate([
            'arrival_date' => 'required',
            'departure_date' => 'required',
            'id' => 'required',
        ]);

        DB::table('accomodations')
        ->where('id','=',$request->id)
        ->update([
            'arrival_date' => $request->arrival_date,
            'departure_date' => $request->departure_date,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->route('acc_report')->with('suc','Updated successfully'); 

    }

    public function fetch(Request $request)
    {
        $accId = $request->input('acc_id');

        $logs = DB::table('whatsapp_logs')
            ->where('acc_id', $accId)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($logs->isEmpty()) {
            return '<p class="text-warning">No data found.</p>';
        }

        $html = '<table class="table table-bordered">';
        $html .= '<thead><tr><th>Template</th><th>Date</th><th>Status</th></tr></thead><tbody>';

        foreach ($logs as $log) {
            $template = $log->template_name;
            $html .= '<tr>';
            $html .= '<td>' . $template . '</td>';
            $html .= '<td>' . date('d-m-Y h:i A', strtotime($log->created_at)) . '</td>';
            $html .= '<td>' . $log->status . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    public function cancellation(Request $request)
    {
        if ($request->ajax()) {

            $rowId = $request->rowId;

            $sql = DB::table('accomodations')
                ->whereIn('id',$rowId)
                ->update([
                    'status' => 1
                ]);

            // logs
            AppHelp::log($rowId,'Update','Updated',[]);
                
            if($sql){

                return response()->json([
                    'status' => 1,
                    'message' => 'Revoke successfully'
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Invalid request'
        ]);
    }

    public function payments(Request $request){
        $payments = Payment::with('event')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function payment_export()
    {
        return Excel::download(new PaymentsExport, 'payments.xlsx');
    }

    public function search_guest(Request $request)
    {
        $query = trim($request->get('search'));

        $guests = DB::table('accomodations')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($q2) use ($query) {
                    $q2->where('fname', 'like', "%{$query}%")
                    ->orWhere('lname', 'like', "%{$query}%")
                    ->orWhere(DB::raw("CONCAT(fname, ' ', lname)"), 'like', "%{$query}%") // Full name search
                    ->orWhere('reg_id', 'like', "%{$query}%")
                    ->orWhere('mobile', 'like', "%{$query}%");
                });
            })
            ->get();

        if ($guests->isEmpty()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No guests found',
                'data'    => []
            ]);
        }

        // Status mapping
        $statuses = [
            ['id' => 1, 'name' => 'Confirmed', 'color' => '#28a745'], 
            ['id' => 2, 'name' => 'Yet to Confirm', 'color' => '#ffc107'],
            ['id' => 3, 'name' => 'Cancelled', 'color' => '#ff0000'],
            ['id' => 4, 'name' => 'Allocated', 'color' => '#ff5e33'],
            ['id' => 5, 'name' => 'Approved', 'color' => '#77980a'],
            ['id' => 6, 'name' => 'CheckedIn', 'color' => '#038C8A'],
            ['id' => 7, 'name' => 'CheckedOut', 'color' => '#f45766'],
            ['id' => 8, 'name' => 'Allocation Cancelled', 'color' => '#ff0000'],
        ];

        // Map guests with status info
        $data = $guests->map(function ($guest) use ($statuses) {
            $statusInfo = collect($statuses)->firstWhere('id', (int) $guest->status);

            return [
                'id'             => $guest->id,
                'reg_id'         => $guest->reg_id,
                'fname'          => $guest->fname,
                'lname'          => $guest->lname,
                'mobile'         => $guest->mobile,
                'email'          => $guest->email,
                'city'           => $guest->city,
                'state'          => $guest->state,
                'arrival_date'   => $guest->arrival_date,
                'departure_date' => $guest->departure_date,
                'status'         => $statusInfo ? $statusInfo['name'] : 'Unknown',
                'status_color'   => $statusInfo ? $statusInfo['color'] : '#6c757d',
            ];
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Guests fetched successfully',
            'data'    => $data
        ]);
    }

    public function disabled_event(Request $request){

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
            $query = $query->where('es.status',0);
            $query = $query->where(function ($query) {
                $query->whereIn('a.status', [2,3,7,8])
                      ->orWhereNull('a.status');
            });

            // // Not show if accomodation value is not Required and status value is 1 
            // $query = $query->where(function ($q) {
            //     $q->where('a.accomodation', '=', 'Required') // keep all 'Required'
            //     ->orWhere('a.status', '!=', 1)             // keep any row not confirmed
            //     ->orWhereNull('a.accomodation')            // keep nulls
            //     ->orWhereNull('a.status');                 // in case status is null
            // });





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

            // accomodation
            $query = $query->when(!empty($selectedAccom), function($query) use ($selectedAccom) {
                return $query->where('a.accomodation', $selectedAccom);
            });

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
                'a.confirmed_at',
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

                    $cnf = ($row->status == 1 && !empty($row->confirmed_at))? date("d/m/Y h:i A",strtotime($row->confirmed_at)) : '';
                    
                    $required = $cnf.' ' .$required;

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
                ->addColumn('wa_logs', function($row){
                    return '<span class="badge bg-primary text-white view-logs-btn" style="cursor:pointer;" data-id="'.$row->id.'" data-name="'.$row->fname.' '.$row->lname.'">View WA Logs</span>';
                })
                ->addColumn('created_at', function($row){
                    return date('Y-m-d H:i:s A', strtotime($row->created_at));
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

        $data['title'] = "Disabled Events Details";
        $data['tags'] = "Disabled Events Details";
        return view('accomodations.disabled_events',$data);
    }
     public function globalSearch(Request $request)
    {
        $term = $request->get('q');

        $results = DB::table('accomodations as a')
        ->leftJoin('event_settings as es', 'a.event_id', '=', 'es.event_id')
        ->select('a.id','a.reg_id','a.fname','a.lname','a.status')
        ->where(function($q) use ($term) {
            $q->where('a.reg_id', 'like', "%{$term}%")
            ->orWhere('a.fname', 'like', "%{$term}%")
            ->orWhere('a.lname', 'like', "%{$term}%");
        })
        ->limit(10)
        ->get();

        return response()->json($results);
    }

    public function redirect(Request $request)
        {
        $guestId = $request->query('guest_id');
        $status  = $request->query('status');

        // Fetch accommodation
        $accomodation = DB::table('accomodations')->where('id', $guestId)->first();

        if (!$accomodation) {
            return redirect()->route('acc_report')->with('error', 'Guest not found.');
        }

        // Check if deleted
        if ($accomodation->is_deleted) {
            return redirect()->route('revoke_acc', ['guest_id' => $guestId]);
        }

        
        // Otherwise, check by status
        $redirectMap = [
            "Confirmed"            => "acc_report",
            "Yet to Confirm"       => "acc_report",
            "Cancelled"            => "cancelled_acc_report",
            "Allocated"            => "approval.index",
            "Approved"             => "checkin.index",
            "CheckedIn"            => "checkin.index",
            "CheckedOut"           => "checked_out_index",
            "Allocation Cancelled" => "cancelled_acc_report",
        ];

        
        $route = $redirectMap[$status] ?? "acc_report";
        
        if($accomodation->accomodation == "Self Arranged" && $accomodation->status == 1){
            return redirect()->route('self_acc_report', ['guest_id' => $guestId]);
        }
        return redirect()->route($route, ['guest_id' => $guestId]);
    }

}
