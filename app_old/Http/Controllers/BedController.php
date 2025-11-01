<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use Illuminate\Http\Request;

class BedController extends Controller
{

    public function __construct(){
        $this->middleware('permission:Building', ['only' => ['index']]);
        $this->middleware('permission:Building', ['only' => ['create','store']]);
        $this->middleware('permission:Building', ['only' => ['edit','update']]);
        $this->middleware('permission:Building', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){

            $roomId = $request->roomId;

            $rooms = Bed::where('room_id', $roomId)->get();
    
            if($rooms->isNotEmpty()){
                return response()->json([
                    'status' => 1,
                    'data' => $rooms
                ]);
            }
    
            return response()->json([
                'status' => 0
            ]);

        }

        return Bed::all();
    }

    public function store(Request $request){

        if($request->ajax()){

            $roomId = $request->roomId;
            $name = $request->name;
            $name = !empty($name)? $name : '';

            $start = $request->start;
            $end = $request->end;

            if($start > $end){
                return response()->json([
                    'status' => 0,
                    'message' => 'Start range must be less than end range'
                ]);
            }

            // Ensure at least one of the fields is filled
            if(empty($name) && empty($start) && empty($end)) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Beds field cannot be empty'
                ]);
            }

            $data = [];

            $time = date('Y-m-d H:i:s');

            if(!empty($start) && !empty($end)){
                for($i=$start;$i<=$end;$i++){
                    $n = $name.''.$i;
                    $data[] = [
                        'name' => $n,
                        'room_id' => $roomId,
                        'created_at' => $time,
                    ];
                }
            } else {

                $data[] = [
                    'name' => $name,
                    'room_id' => $roomId,
                    'created_at' => $time,
                ];

            }


            $bed = Bed::insert($data);

            if($bed){
                return response()->json([
                    'status' => 1,
                    'message' => 'Bed created',
                ]);
            }

            return response()->json([
                'status' => 0,
                'message' => 'Oops something went wrong!'
            ]);

        }
    }

    public function update(Request $request){
        
        if($request->ajax()){

            $id = $request->id;

            $bed = Bed::findOrfail($id);

            $bed->update([
                'name' => $request->name
            ]);

            return response()->json([
                'status' => 1,
                'message' => 'Updated',
            ]);

        }

    }


    public function destroy(Request $request)
    {
        if($request->ajax()){


            $bedId = $request->bedId;

            $delete = Bed::where('id','=',$bedId)->delete();
            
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

