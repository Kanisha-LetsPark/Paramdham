<?php

namespace App\Http\Controllers;

use App\Models\RegisterType; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class RegisterTypeController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = RegisterType::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('registertypes.edit',['registertype' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('registertypes.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Register Type";
        $data['tags'] = "Register Type Details";
        return view('setting.reg_type_index',$data);

    }


    public function create(){
        $data['title'] = "Register Type";
        $data['tags'] = "Add";
        return view('setting.reg_type_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:register_types',
        ]);

        RegisterType::create([
            'name' => ucfirst($request->name),
        ]);

        return redirect()->route('registertypes.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $RegisterTypes = RegisterType::findOrFail($id);

        $data['title'] = "Register Types";
        $data['tags'] = "Update";
        $data['record'] = $RegisterTypes;
        return view('setting.reg_type_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $RegisterTypes = RegisterType::findOrFail($id); 
        $RegisterTypes->update([
            'name' => $request->name,
        ]);

        return redirect()->route('registertypes.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $RegisterTypes = RegisterType::findOrFail($id); // Retrieve specific field RegisterTypes
        $RegisterTypes->delete(); // Delete the resource
        return redirect()->route('registertypes.index')->with('suc','Deleted successfully'); 
    }
}
