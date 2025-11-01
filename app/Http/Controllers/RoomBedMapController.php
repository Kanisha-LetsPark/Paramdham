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
    public function roomDetail(Request $request){

        if ($request->ajax()) {

            $roomId = $request->rId;
            $buildingId = $request->bId;
            $date = $request->date;
            // $date = empty($date)? date("Y-m-d") : $date;

            // Common base query
            $baseQuery = DB::table('accomodations as a')
                ->leftJoin('event_settings as e', 'a.event_id', '=', 'e.event_id')
                ->leftJoin('buildings as b', 'a.building_id', '=', 'b.id')
                ->leftJoin('locations as l', 'b.location', '=', 'l.id')
                ->leftJoin('rooms as r', 'a.room_id', '=', 'r.id')
                ->leftJoin('beds as bed', 'a.bed_id', '=', 'bed.id')
                ->select([
                    DB::raw('IFNULL(e.event_name, "") as event_name'),
                    DB::raw('IFNULL(a.reg_id, "") as reg_id'),
                    DB::raw('IFNULL(a.fname, "") as fname'),
                    DB::raw('IFNULL(a.lname, "") as lname'),
                    DB::raw('IFNULL(a.gender, "") as gender'),
                    DB::raw('IFNULL(a.age, "") as age'),
                    DB::raw('IFNULL(a.city, "") as city'),
                    DB::raw('IFNULL(a.mobile, "") as mobile'),
                    DB::raw('IFNULL(b.name, "") as build_name'),
                    DB::raw('IFNULL(r.name, "") as room_name'),
                    DB::raw('IFNULL(bed.name, "") as bed_name'),
                    DB::raw('IFNULL(l.name, "") as location'),
                    DB::raw('IFNULL(a.status, "") as status'),
                    DB::raw('IFNULL(DATE(a.arrival_date), "") as arrival_date'),
                    DB::raw('IFNULL(DATE_FORMAT(a.arrival_date, "%h:%i %p"), "") as arrival_time'),
                    DB::raw('IFNULL(DATE(a.departure_date), "") as departure_date'),
                    DB::raw('IFNULL(DATE_FORMAT(a.departure_date, "%h:%i %p"), "") as departure_time'),
                ])
                ->where('a.building_id', $buildingId)
                ->where('a.room_id', $roomId);

            // Arrival list (with optional date filter)
            $arrivalData = (clone $baseQuery)
                ->when(!empty($date), function ($query) use ($date) {
                    return $query->whereDate('a.arrival_date', $date);
                })
                ->orderBy('a.arrival_date', 'asc')
                ->get();

            // Departure list (with optional date filter)
            $departureData = (clone $baseQuery)
                ->when(!empty($date), function ($query) use ($date) {
                    return $query->whereDate('a.departure_date', $date);
                })
                ->orderBy('a.departure_date', 'asc')
                ->get();

            if ($arrivalData->isEmpty() && $departureData->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'message' => 'No data found.'
                ]);
            }

            return response()->json([
                'status' => 1,
                'arrival' => $arrivalData,
                'departure' => $departureData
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


}
