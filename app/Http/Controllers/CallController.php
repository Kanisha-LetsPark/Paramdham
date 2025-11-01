<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CallController extends Controller
{
    public function store(Request $request)
    {
        DB::table('call_logs')->insert([
            'guest_id' => $request->guest_id,
            'to_guest' => $request->to_guest,
            'related_to' => $request->related_to,
            'call_type' => $request->call_type,
            'call_start_time' => $request->call_start_time,
            'call_duration' => $request->call_duration,
            'description' => $request->description,
            'created_by' => auth()->user()->id,
            'created_at' => now(),
        ]);

        return response()->json(['status' => 1]);
    }

    public function history(Request $request)
    {
        $logs = DB::table('call_logs')
            ->where('guest_id', $request->guest_id)
            ->leftJoin('cms_users', 'cms_users.id', '=', 'call_logs.created_by')
            ->orderBy('call_logs.created_at', 'desc')
            ->get(['call_logs.*', 'cms_users.name as added_by']);

        $html = '<ul class="list-group">';
        foreach ($logs as $log) {
            $html .= '<li class="list-group-item">
                        <strong>'.$log->call_type.'</strong> | '.$log->related_to.'
                        <br><small>'.$log->description.'</small>
                        <br><span class="text-muted">Added by '.$log->added_by.' on '.date('d M Y h:i A', strtotime($log->created_at)).'</span>
                    </li>';
        }
        $html .= '</ul>';

        return response()->json(['html' => $html]);
    }
}
