<?php

namespace App\Http\Controllers;

use App\Models\Building;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;


use App\Helpers\AppHelp;


class BuildingController extends Controller
{


    public function __construct(){
        $this->middleware('permission:Building', ['only' => ['index']]);
        $this->middleware('permission:Building', ['only' => ['create','store']]);
        $this->middleware('permission:Building', ['only' => ['edit','update']]);
        $this->middleware('permission:Building', ['only' => ['destroy']]);
    }

    public function events(Request $request){

        $data['location'] = AppHelp::location();

        $data['title'] = "Building";
        $data['tags'] = "Building Details";
        return view('building.index',$data);
    }


    // Store a new building
    public function store(Request $request){
        
        $data = [
            'name' => $request->name,
            'location' => $request->location,
            'status' => 1
        ];


        // Check if the building name already exists
        $existingBuilding = Building::select('id')
            ->where('name', $request->name)
            ->where('location',$request->location)
            ->first();

        if($existingBuilding !== null) {
            return response()->json([
                'status' => 0,
                'message' => 'Building name '.$request->name.' already exists',
            ]);
        }

        

        $building = Building::create($data);

        $location = AppHelp::location();

        if($building){
            return response()->json([
                'status' => 1,
                'message' => 'Building created',
                'data' => $building,
                'location' => $location
            ]);
        }

        return response()->json([
            'status' => 0,
        ]);

    }

    // Retrieve buildings for a specific event
    public function index(Request $request){

        if($request->ajax()){

            $buildings = Building::orderBy('id','desc')->get();

            $location = AppHelp::location();
    
            if($buildings->isNotEmpty()){
                return response()->json([
                    'status' => 1,
                    'data' => $buildings,
                    'location' => $location,
                ]);
            }
    
            return response()->json([
                'status' => 0
            ]);

        }
      
    }

    // Update a specific building
    public function update(Request $request){
        
        $id = $request->id;

        $building = Building::findOrFail($id);
        $update = $building->update(['name' => $request->name,'location' => $request->location]);
        
        if($update){
            return response()->json([
                'status' => 1,
                'message' => 'Updated',
            ]);
        }

        return response()->json([
            'status' => 0
        ]);

    }

    // Delete a specific building
    public function destroy(Request $request){

        if($request->ajax()){


            $id = $request->id;

            $building = Building::destroy($id);
            
            // Delete rooms and beds
            $rooms = DB::table('rooms')
            ->select('id')
            ->where('building_id','=',$id)
            ->get();
            if($rooms->isNotEmpty()){
                $ids = $rooms->pluck('id');
                DB::table('beds')->whereIn('room_id',$ids)->delete();
                DB::table('rooms')->whereIn('id',$ids)->delete();
            }
            // End

            
            if($building){
                return response()->json([
                    'status' => 1,
                    'message' => 'Deleted',
                ]);
            }
    
            return response()->json([
                'status' => 0
            ]);
    

        }

    }


    // building status
    public function status(Request $request){

        if($request->ajax()){

            $status = $request->status;
            $status = ($status == 1)? 0 : 1;
            $id = $request->id;

            $data = Building::where('id','=',$id)->update([
                'status' => $status,
            ]);

            if($data){
                return response()->json([
                    'status' => 1,
                    'message' => 'Status changed'
                ]);
            }

            return response()->json([
                'status' => 0
            ]);

        }

    }


}
