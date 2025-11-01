<?php

namespace App\Http\Controllers;

use App\Models\InputFieldSetting as FieldSetting; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class InputFieldSettingController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:input-field', ['only' => ['index']]);
        $this->middleware('permission:input-field', ['only' => ['create','store']]);
        $this->middleware('permission:input-field', ['only' => ['edit','update']]);
        $this->middleware('permission:input-field', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = FieldSetting::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('fields.edit',['field' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('fields.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Form Field";
        $data['tags'] = "Form Field Details";
        return view('setting.field_index',$data);

    }


    public function create(){
        $data['title'] = "Form Field";
        $data['tags'] = "Add";
        return view('setting.field_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:input_field_settings',
        ]);

        FieldSetting::create([
            'name' => ucfirst($request->name),
            'code' => strtoupper($request->code)
        ]);

        return redirect()->route('fields.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $fieldSetting = FieldSetting::findOrFail($id);

        $data['title'] = "Form Field";
        $data['tags'] = "Update";
        $data['record'] = $fieldSetting;
        return view('setting.field_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
        ]);

        $fieldSetting = FieldSetting::findOrFail($id); 
        $fieldSetting->update([
            'name' => $request->name,
            'code' => strtoupper($request->code)
        ]);

        return redirect()->route('fields.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $fieldSetting = FieldSetting::findOrFail($id); // Retrieve specific field setting
        $fieldSetting->delete(); // Delete the resource
        return redirect()->route('fields.index')->with('suc','Deleted successfully'); 
    }
}
