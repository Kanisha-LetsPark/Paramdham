<?php

namespace App\Http\Controllers;

use App\Models\Designation; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class DesignationController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = Designation::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('designations.edit',['designation' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('designations.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Designation";
        $data['tags'] = "Designation Details";
        return view('setting.designation_index',$data);

    }


    public function create(){
        $data['title'] = "Designation";
        $data['tags'] = "Add";
        return view('setting.designation_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:designations',
        ]);

        Designation::create([
            'name' => ucfirst($request->name),
        ]);

        return redirect()->route('designations.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $designations = Designation::findOrFail($id);

        $data['title'] = "Designations";
        $data['tags'] = "Update";
        $data['record'] = $designations;
        return view('setting.designation_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $designations = Designation::findOrFail($id); 
        $designations->update([
            'name' => $request->name,
        ]);

        return redirect()->route('designations.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $designations = Designation::findOrFail($id); // Retrieve specific field Designations
        $designations->delete(); // Delete the resource
        return redirect()->route('designations.index')->with('suc','Deleted successfully'); 
    }
}
