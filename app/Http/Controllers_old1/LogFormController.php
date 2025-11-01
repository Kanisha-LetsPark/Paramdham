<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

class LogFormController extends Controller
{
    

    public function __construct(){
        // $this->middleware('permission:logs', ['only' => ['index']]);
    }
    

    public function index(Request $request){


       // Ajax Request datatable
       if($request->ajax()){

            $acc_id = $request->id;

            $data = DB::table('logs_forms')
            ->where('acc_id','=',$acc_id)
            ->orderBy('id','desc')
            ->get();

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action',function($row){
                        return $row->action;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
        // End

        $data['id'] = $request->id;   
     
        $data['title'] = "Logs";
        $data['tags'] = "Logs";
        return view('accomodations.logs',$data);
    }


    // Profile details
    public function formDetail(Request $request){

        $ids = [];

        $userId = $request->input('users');
        $id = $request->input('id');
        if(!empty($userId)){
            $ids = explode(",",$userId);
        }
        else if(!empty($id)){
            $ids = [$id];
        }

        if(empty($ids)){
            return redirect()->back()->with('warn', 'No record selected!');
        }

        $query = DB::table('accomodations as a')
            ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
            ->leftJoin('event_settings as events','a.event_id','=','events.event_id')
            ->whereIn('a.id',$ids)
            ->select('a.id','a.reg_id','a.event_id','a.source','a.photo','a.fname','a.lname','a.total_people',
            'a.gender','a.age','a.mobile','a.comments','a.accomodation','a.arrival_date','a.departure_date',
            'a.created_at','events.event_name',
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

            DB::raw('IFNULL(ls.name,"") as lead_name'),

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

            )->get();

        // Get unique reg_ids to find all related members
        $regIds = $query->pluck('reg_id')->unique();

        // Get all records having same reg_id for sub-members
        $allRelated = DB::table('accomodations')
            ->whereIn('reg_id', $regIds)
            ->select('id', 'reg_id', 'photo', 'fname', 'lname', 'age', 'gender', 'mobile')
            ->get()
            ->groupBy('reg_id');

        // Attach sub_members to each record
        foreach ($query as $record) {
            $record->sub_members = $allRelated[$record->reg_id]
                ->filter(fn($sub) => $sub->id !== $record->id)
                ->map(fn($sub) => [
                    'photo' => $sub->photo,
                    'name' => trim($sub->fname . ' ' . $sub->lname),
                    'age' => $sub->age,
                    'gender' => $sub->gender,
                    'mobile' => $sub->mobile,
                ])
                ->values();
        }

        // dd($query);

        $data['records'] = $query->isNotEmpty()? $query : null;      

        $data['title'] = "Logs";
        $data['tags'] = "Logs";
        
        return view('accomodations.form_detail',$data);

    }


}
