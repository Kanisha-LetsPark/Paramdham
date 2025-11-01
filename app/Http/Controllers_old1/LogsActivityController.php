<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use DataTables;

class LogsActivityController extends Controller
{
    

    public function __construct(){
        $this->middleware('permission:logs-activity', ['only' => ['index']]);
        $this->middleware('permission:logs-activity', ['only' => ['create','store']]);
        $this->middleware('permission:logs-activity', ['only' => ['edit','update']]);
        $this->middleware('permission:logs-activity', ['only' => ['destroy']]);
    }
    

    public function index(Request $request){


        if ($request->ajax()) {

            $userId = $request->get('user_id');
            $limit = $request->get('limit', 100);  // Default limit is 5
            $page = $request->get('page', 1); 
        
            // Fetch activities from the database and group by date
            $activities = DB::table('logs_activity');
            $activities = $activities->select(DB::raw('DATE(created_at) as date'), 'username','path','type', 'activity', 'created_at');
            $activities = $activities->where('user_id', $userId);

            $totalRecords = $activities->count();

            $activities = $activities->orderBy('created_at', 'desc');
            $activities = $activities->skip(($page - 1) * $limit);
            $activities = $activities->take($limit);
            $activities = $activities->get();

            $totals = $activities->count();
        
            // Determine if there's more data
            $hasMore = $totalRecords > $totals;
        
            return response()->json([
                'activities' => $activities,
                'hasMore' => $hasMore, 
                'records' => $totals,
                'totals' => $totalRecords,
            ]);
        }
        

        $sql = DB::table('cms_users')
        ->select('id','name')
        ->where('status','=',1)
        ->get();

        $data['users'] = ($sql->isNotEmpty())? $sql : null;

        // End
        $data['title'] = "User Activity";
        $data['tags'] = "User Activity";
        return view('users.logs_activity',$data);
    }


}
