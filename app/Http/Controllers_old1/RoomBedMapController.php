<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Helpers\AppHelp;

use App\Exports\BuildingData;
use App\Exports\RoomDetailExport;
use Maatwebsite\Excel\Facades\Excel;


class RoomBedMapController extends Controller
{
    

    public function __construct(){
        $this->middleware('permission:View-Occupancy', ['only' => ['index']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['create','store']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['edit','update']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        $data['location'] = AppHelp::location();

        $data['title'] = "Room and Beds";
        $data['tags'] = "Room and Beds List";
        return view('building.room_bed_map',$data);

    }

    // Get building based on location selection
    public function getBuilding(Request $request){

        if($request->ajax()){

            $location = $request->input('location');

            $data = DB::table('buildings')
            ->select('id','name')
            ->where('location','=',$location)
            ->where('status','=',1)
            ->get();

            if($data->isEmpty()) { 
                return response()->json([
                    'status' => 0,
                    'message' => 'No data found.'
                ]);
            }

            return response()->json([
                'status' => 1,
                'data' => $data
            ]);

        }

    }


    // Get user data based on 
    public function roomDetail(Request $request)
    {
        if ($request->ajax()) {
            $roomId = $request->rId;
            $buildingId = $request->bId;
            $date = $request->date;

            // Base query without comments
            $baseQuery = DB::table('accomodations as a')
                ->leftJoin('event_settings as e', 'a.event_id', '=', 'e.event_id')
                ->leftJoin('buildings as b', 'a.building_id', '=', 'b.id')
                ->leftJoin('locations as l', 'b.location', '=', 'l.id')
                ->leftJoin('rooms as r', 'a.room_id', '=', 'r.id')
                ->leftJoin('beds as bed', 'a.bed_id', '=', 'bed.id')
                ->select([
                    'a.id',
                    'e.event_name',
                    'a.reg_id',
                    'a.fname',
                    'a.lname',
                    'a.gender',
                    'a.age',
                    'a.city',
                    'a.mobile',
                    'b.name as build_name',
                    'r.name as room_name',
                    'bed.name as bed_name',
                    'l.name as location',
                    'a.status',
                    DB::raw('DATE(a.arrival_date) as arrival_date'),
                    DB::raw('DATE_FORMAT(a.arrival_date, "%h:%i %p") as arrival_time'),
                    DB::raw('DATE(a.departure_date) as departure_date'),
                    DB::raw('DATE_FORMAT(a.departure_date, "%h:%i %p") as departure_time'),
                ])
                ->where('a.building_id', $buildingId)
                ->where('a.room_id', $roomId);

            // Arrival list
            $arrivalData = (clone $baseQuery)
                ->when(!empty($date), function ($query) use ($date) {
                    return $query->whereDate('a.arrival_date', $date);
                })
                ->orderBy('a.arrival_date', 'asc')
                ->get();

            // Departure list
            $departureData = (clone $baseQuery)
                ->when(!empty($date), function ($query) use ($date) {
                    return $query->whereDate('a.departure_date', $date);
                })
                ->orderBy('a.departure_date', 'asc')
                ->get();

            // Allocated list
            $allocatedData = (clone $baseQuery)
                ->whereNotIn('a.status',[3, 7, 8])
                ->orderBy('a.bed_id', 'asc')
                ->whereNotNull('a.bed_id')
                ->get();

            // Attach comments separately (grouped by accomodation_id)
            $accomodationIds = collect($arrivalData)->pluck('id')
                ->merge($departureData->pluck('id'))
                ->merge($allocatedData->pluck('id'))
                ->unique();

            $comments = DB::table('comments')
                ->whereIn('accomodations_id', $accomodationIds)
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy('accomodations_id');

            // Attach comments to each dataset
            foreach ([$arrivalData, $departureData, $allocatedData] as $dataset) {
                foreach ($dataset as $item) {
                    $item->comments = $comments[$item->id] ?? collect();
                    $item->latest_comment = $item->comments->first()->comment ?? null;
                }
            }

            if ($arrivalData->isEmpty() && $departureData->isEmpty() && $allocatedData->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'message' => 'No data found.'
                ]);
            }

            return response()->json([
                'status' => 1,
                'arrival' => $arrivalData,
                'departure' => $departureData,
                'allocated' => $allocatedData
            ]);
        }

    }



    public function exports(Request $request){

        $buildingId = $request->input('buildingId');

        // Fetch data that would be exported (example)
        $data = DB::table('accomodations')
        ->select('id')
        ->where('building_id','=',$buildingId)
        ->get();
        if ($data->isEmpty()) { 
            // Return JSON error message (AJAX-safe)
            return response()->json([
                'success' => false,
                'message' => 'No data found for export.'
            ], 422);
        }

        return Excel::download(new BuildingData($buildingId), 'export_' . now()->format('Ymd_His') . '.xlsx');
    }


    // export room wise
    public function exportRooms(Request $request){

        $buildingId = $request->input('buildingId');
        $roomId = $request->input('roomId');
        $date = $request->input('date');

        // Check for data existence
        $hasData = DB::table('accomodations')
        ->where('building_id', $buildingId)
        ->where('room_id', $roomId)
        ->where(function ($query) use ($date) {
            if (!empty($date)) {
                $query->whereDate('departure_date', $date)
                      ->orWhereDate('arrival_date', $date);
            }
        })
        ->exists();

        if(!$hasData) { 
            // Return JSON error message (AJAX-safe)
            return response()->json([
                'success' => false,
                'message' => 'No data found for export.'
            ], 422);
        }

        return Excel::download(new RoomDetailExport($buildingId,$roomId,$date), 'room' . now()->format('Ymd_His') . '.xlsx');
    }

    public function store_comment(Request $request)
    {
        $id = DB::table('comments')->insertGetId([
            'accomodations_id' => $request->accomodations_id,
            'comment' => $request->comment,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Comment saved successfully!',
            'comment' => $request->comment,
            'id' => $id
        ]);       
    }

}
