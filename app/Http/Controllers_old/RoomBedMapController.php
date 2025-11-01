<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Helpers\AppHelp;


class RoomBedMapController extends Controller
{
    

    public function __construct(){
        $this->middleware('permission:View-Occupancy', ['only' => ['index']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['create','store']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['edit','update']]);
        $this->middleware('permission:View-Occupancy', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        $data['buildings'] = AppHelp::buildings();

        $data['title'] = "Room and Beds";
        $data['tags'] = "Room and Beds List";
        return view('building.room_bed_map',$data);

    }


}
