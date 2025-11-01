<?php

namespace App\Http\Controllers;

use App\Models\GenderSetting; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class GenderSettingController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = GenderSetting::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('color_code', function($row){
                return '<span style="padding:5px;color:#fff;background-color:'.$row->color_code.';">'.$row->color_code.'</span>';
            })
            ->addColumn('action', function($row){
                return '<a href="'.route('genders.edit',['gender' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('genders.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action','color_code'])
            ->make(true);
        }

        $data['title'] = "Gender Setting";
        $data['tags'] = "Gender Details";
        return view('setting.gender_index',$data);

    }


    public function create(){
        $data['title'] = "Gender Setting";
        $data['tags'] = "Add";
        return view('setting.gender_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:gender_settings',
            'color_code' => 'required|string|max:255',
        ]);

        GenderSetting::create([
            'name' => ucfirst($request->name),
            'color_code' => strtoupper($request->color_code)
        ]);

        return redirect()->route('genders.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $genderSetting = GenderSetting::findOrFail($id);

        $data['title'] = "Gender Setting";
        $data['tags'] = "Update";
        $data['record'] = $genderSetting;
        return view('setting.gender_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'color_code' => 'required|string|max:255',
        ]);

        $genderSetting = GenderSetting::findOrFail($id); 
        $genderSetting->update([
            'name' => $request->name,
            'color_code' => $request->color_code
        ]);

        return redirect()->route('genders.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $genderSetting = GenderSetting::findOrFail($id); // Retrieve specific field setting
        $genderSetting->delete(); // Delete the resource
        return redirect()->route('genders.index')->with('suc','Deleted successfully'); 
    }
}
