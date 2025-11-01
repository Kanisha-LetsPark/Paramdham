<?php

namespace App\Http\Controllers;

use App\Models\LeadSetting; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class LeadSettingController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:lead-setting', ['only' => ['index']]);
        $this->middleware('permission:lead-setting', ['only' => ['create','store']]);
        $this->middleware('permission:lead-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:lead-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = LeadSetting::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('color_code', function($row){
                return '<span style="padding:5px;color:#fff;background-color:'.$row->color_code.';">'.$row->color_code.'</span>';
            })
            ->addColumn('action', function($row){
                return '<a href="'.route('leads.edit',['lead' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('leads.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action','color_code'])
            ->make(true);
        }

        $data['title'] = "Visitor Category";
        $data['tags'] = "Visitor Category Details";
        return view('setting.lead_index',$data);

    }


    public function create(){
        $data['title'] = "Visitor Category";
        $data['tags'] = "Add";
        return view('setting.lead_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'color_code' => 'required|string|max:255',
        ]);

        LeadSetting::create([
            'name' => ucfirst($request->name),
            'color_code' => strtoupper($request->color_code)
        ]);

        return redirect()->route('leads.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $LeadSetting = LeadSetting::findOrFail($id);

        $data['title'] = "Visitor Category";
        $data['tags'] = "Update";
        $data['record'] = $LeadSetting;
        return view('setting.lead_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'color_code' => 'required|string|max:255',
        ]);

        $LeadSetting = LeadSetting::findOrFail($id); 
        $LeadSetting->update([
            'name' => $request->name,
            'color_code' => $request->color_code
        ]);

        return redirect()->route('leads.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $LeadSetting = LeadSetting::findOrFail($id); // Retrieve specific field setting
        $LeadSetting->delete(); // Delete the resource
        return redirect()->route('leads.index')->with('suc','Deleted successfully'); 
    }
}
