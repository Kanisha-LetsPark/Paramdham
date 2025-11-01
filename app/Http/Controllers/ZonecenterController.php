<?php

namespace App\Http\Controllers;

use App\Models\Zonecenter; // Make sure to import the model
use Illuminate\Http\Request;

use Illuminate\Validation\Rule;

use DataTables;

class ZonecenterController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = Zonecenter::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('zonecenters.edit',['zonecenter' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('zonecenters.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Zone & Center";
        $data['tags'] = "Zone & Center Details";
        return view('setting.zone_center_index',$data);

    }

    // Zones
    public function zones(){
      $zones = array_map(fn($z) => "Zone-$z", range(1, 6));
      $zones[] = "Other Seva Member";
      return $zones;
    }


    public function create(){

        $data['zones'] = $this->zones();

        $data['title'] = "Zone & Center";
        $data['tags'] = "Add";
        return view('setting.zone_center_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'zone' => 'required|string|max:255',
            'center' => [
                'required',
                'string',
                'max:255',
                Rule::unique('zone_center')->where(function ($query) use ($request) {
                    return $query->where('zone', $request->zone);
                }),
            ],
        ]);

        Zonecenter::create([
            'zone' => $request->zone,
            'center' => $request->center,
        ]);

        return redirect()->route('zonecenters.index')->with('suc','Created successfully'); 
    }


    public function edit($id){

        $data['zones'] = $this->zones();
 
        $zonecenters = Zonecenter::findOrFail($id);

        $data['title'] = "Zone & Center";
        $data['tags'] = "Update";
        $data['record'] = $zonecenters;
        return view('setting.zone_center_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'zone' => 'required|string|max:255',
            'center' => 'required|string|max:255',
        ]);

        $zonecenters = Zonecenter::findOrFail($id); 
        $zonecenters->update([
            'zone' => $request->zone,
            'center' => $request->center,
        ]);

        return redirect()->route('zonecenters.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $zonecenters = Zonecenter::findOrFail($id); // Retrieve specific field zonecenters
        $zonecenters->delete(); // Delete the resource
        return redirect()->route('zonecenters.index')->with('suc','Deleted successfully'); 
    }
}
