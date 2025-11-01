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

        $id = $request->id;

        $query = DB::table('accomodations as a')
            ->leftJoin('lead_settings as ls','a.segregate','=','ls.id')
            ->where('a.id','=',$id)
            ->select('a.id','a.reg_id','a.event_id','a.source','a.photo','a.fname','a.lname',
            'a.gender','a.age','a.mobile','a.comments',
            'a.accomodation','a.arrival_date','a.departure_date','a.created_at',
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
            )->first();

        $data['record'] = $query?? $query;    

        $data['title'] = "Logs";
        $data['tags'] = "Logs";
        return view('accomodations.form_detail',$data);

    }


}
