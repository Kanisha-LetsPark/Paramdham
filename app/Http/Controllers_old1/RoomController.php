<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{


    public function __construct(){
        $this->middleware('permission:Building', ['only' => ['index']]);
        $this->middleware('permission:Building', ['only' => ['create','store']]);
        $this->middleware('permission:Building', ['only' => ['edit','update']]);
        $this->middleware('permission:Building', ['only' => ['destroy']]);
    }

    
    public function index(Request $request){


        if($request->ajax()){

            $building_id = $request->building_id;
            
            // $data = Room::where('building_id','=',$building_id)->get();

            // Get rooms with bed count
            $data = Room::where('building_id', $building_id)
            ->withCount('beds')  // Get the count of beds related to each room
            ->get();

            $type = \App\Helpers\AppHelp::types();

            $gender_types = \App\Models\GenderSetting::get();


            if($data->isNotEmpty()){
                return response()->json([
                    'status' => 1,
                    'data' => $data,
                    'types' => $type,
                    'gender_types' => $gender_types,
                ]);
            }

            return response()->json([
                'status' => 0,
            ]);

        }


        $building_id = $request->building_id;

        $sql = DB::table('buildings as b')
            ->select('b.name')
            ->where('b.id','=',$building_id)
            ->first();
        if($sql !== null){
            $data['record'] = $sql;
        }

        $data['building_id'] = $building_id;

        $data['types'] = \App\Helpers\AppHelp::types();

        $data['gender'] = \App\Models\GenderSetting::get();


        $data['title'] = "Rooms";
        $data['tags'] = "Rooms Details";
        return view('building.rooms',$data);
    }

    public function store(Request $request){

        if($request->ajax()){

            $name = $request->name;
            $building_id = $request->building_id;
            $type = $request->type;
            $gender = $request->gender;

            $data = [
                'name' => $name,
                'type' => $type,
                'gender' => $gender,
                'building_id' => $building_id,
            ];

            $room = Room::create($data);
            if($room){
                return response()->json([
                    'status' => 1,
                    'message' => 'Room created',
                ]);
            }   

            return response()->json([
                'status' => 0,
            ]);

        }
    }

    public function update(Request $request){

        if($request->ajax()){

            $name = $request->name;
            $type = $request->type;
            $id = $request->id;
            $gender = $request->gender;

            $data = [
                'name' => $name,
                'type' => $type,
                'gender' => $gender,
            ];

            $room = Room::findOrfail($id);    
            $room->update($data);

            return response()->json([
                'status' => 1,
                'message' => 'Updated',
            ]);

        }
    }


    public function destroy(Request $request)
    {

        if($request->ajax()){

            $id = $request->id;

            $delete = Room::destroy($id);

            // Delete beds
            DB::table('beds')->where('room_id','=',$id)->delete();
            
            if($delete){
                return response()->json([
                    'status' => 1,
                ]);
            }
    
            return response()->json([
                'status' => 0
            ]);

        }

    }
}

