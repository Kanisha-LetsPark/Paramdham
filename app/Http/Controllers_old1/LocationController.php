<?php

namespace App\Http\Controllers;

use App\Models\Location; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class LocationController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:location-setting', ['only' => ['index']]);
        $this->middleware('permission:location-setting', ['only' => ['create','store']]);
        $this->middleware('permission:location-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:location-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = Location::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('locations.edit',['location' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('locations.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Location";
        $data['tags'] = "Location Details";
        return view('setting.location_index',$data);

    }


    public function create(){
        $data['title'] = "Location";
        $data['tags'] = "Add";
        return view('setting.location_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:locations',
        ]);

        Location::create([
            'name' => ucfirst($request->name),
        ]);

        return redirect()->route('locations.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $locations = Location::findOrFail($id);

        $data['title'] = "locations";
        $data['tags'] = "Update";
        $data['record'] = $locations;
        return view('setting.location_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $locations = Location::findOrFail($id); 
        $locations->update([
            'name' => $request->name,
        ]);

        return redirect()->route('locations.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $locations = Location::findOrFail($id); // Retrieve specific field locations
        $locations->delete(); // Delete the resource
        return redirect()->route('locations.index')->with('suc','Deleted successfully'); 
    }
}
