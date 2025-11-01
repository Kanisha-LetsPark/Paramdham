<?php

namespace App\Http\Controllers;

use App\Models\Sevak; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class SevakSettingController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = Sevak::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('sevaks.edit',['sevak' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('sevaks.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Sevak";
        $data['tags'] = "Sevak Details";
        return view('setting.sevak_index',$data);

    }


    public function create(){
        $data['title'] = "Sevak";
        $data['tags'] = "Add";
        return view('setting.sevak_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:sevaks',
        ]);

        Sevak::create([
            'name' => ucfirst($request->name),
        ]);

        return redirect()->route('sevaks.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $sevaks = Sevak::findOrFail($id);

        $data['title'] = "sevaks";
        $data['tags'] = "Update";
        $data['record'] = $sevaks;
        return view('setting.sevak_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $sevaks = Sevak::findOrFail($id); 
        $sevaks->update([
            'name' => $request->name,
        ]);

        return redirect()->route('sevaks.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $sevaks = Sevak::findOrFail($id); // Retrieve specific field sevaks
        $sevaks->delete(); // Delete the resource
        return redirect()->route('sevaks.index')->with('suc','Deleted successfully'); 
    }
}
