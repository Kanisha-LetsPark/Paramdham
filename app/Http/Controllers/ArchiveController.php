<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    /**
     * Display the archive index page with event filter.
     */
    public function index()
    {
        // Get all events that exist in backup_accomodations
        $events = DB::table('event_settings as e')
            ->join('backup_accomodations as b', 'e.event_id', '=', 'b.event_id')
            ->select('e.event_id', 'e.event_name')
            ->groupBy('e.event_id', 'e.event_name')
            ->get();

        return view('archive.index', compact('events'));
    }

    /**
     * Return JSON data for DataTables with optional event filter.
     */
    public function list(Request $request)
{
    $eventId = $request->input('event_id');

    // Subquery to get latest backedup_at per reg_id
    $sub = DB::table('backup_accomodations')
        ->select('reg_id', DB::raw('MAX(backedup_at) as last_backup'))
        ->groupBy('reg_id');

    // Main query
    $data = DB::table('backup_accomodations as b')
        ->joinSub($sub, 'latest', function ($join) {
            $join->on('b.reg_id', '=', 'latest.reg_id')
                 ->on('b.backedup_at', '=', 'latest.last_backup');
        })
        ->leftJoin('event_settings as e', 'b.event_id', '=', 'e.event_id')
        ->select(
            'b.reg_id',
            DB::raw("CONCAT(b.fname, ' ', b.lname) as name"),
            'b.mobile',
            'e.event_name',
            'e.event_short_code',
            'b.status'
        );

    // Event filter
    if ($eventId) {
        $data->where('b.event_id', $eventId);
    }

    return datatables()
        ->of($data)
        ->addIndexColumn()
        ->filter(function ($query) use ($request) {
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->orWhere('b.reg_id', 'like', "%{$search}%")
                      ->orWhere(DB::raw("CONCAT(b.fname, ' ', b.lname)"), 'like', "%{$search}%")
                      ->orWhere('b.mobile', 'like', "%{$search}%")
                      ->orWhere('e.event_name', 'like', "%{$search}%")
                      ->orWhere('e.event_short_code', 'like', "%{$search}%")
                      ->orWhere('b.status', 'like', "%{$search}%");
                });
            }
        })
        ->make(true);
}


    /**
     * Show details of a specific guest.
     */
    public function show($reg_id)
    {
        $guest = DB::table('backup_accomodations')
            ->where('reg_id', $reg_id)
            ->first(); // fetch all columns

        if (!$guest) {
            abort(404, 'Guest not found');
        }

        $events = DB::table('backup_accomodations as b')
            ->join('event_settings as e', 'b.event_id', '=', 'e.event_id')
            ->where('b.reg_id', $reg_id)
            ->select(
                'e.event_name',
                'e.event_short_code',
                'b.checkin_at as arrival',
                'b.checkout_at as departure',
                'b.status',
                'b.backedup_at'
            )
            ->orderByDesc('b.backedup_at')
            ->get();

        foreach ($events as $event) {
            $event->status = match ((int)$event->status) {
                1 => 'Confirmed',
                2 => 'Yet to Confirm',
                3 => 'Cancelled',
                4 => 'Allocated',
                5 => 'Approved',
                6 => 'CheckedIn',
                7 => 'CheckedOut',
                8 => 'Allocation Cancelled',
                default => 'Unknown',
            };
        }

        $guest->name = trim(($guest->fname ?? '') . ' ' . ($guest->lname ?? ''));

        return view('archive.show', compact('guest', 'events'));
    }

}
