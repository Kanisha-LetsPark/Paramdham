<?php

namespace App\Http\Controllers;

use App\Models\Tapsadhana; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

class TapsadhanaController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = Tapsadhana::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                return '<a href="'.route('tapsadhans.edit',['tapsadhan' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('tapsadhans.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        $data['title'] = "Tap Sadhana";
        $data['tags'] = "Tap Sadhana Details";
        return view('setting.tap_sadhana_index',$data);

    }


    public function create(){
        $data['title'] = "Tap Sadhana";
        $data['tags'] = "Add";
        return view('setting.tap_sadhana_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255|unique:tap_sadhana',
        ]);

        Tapsadhana::create([
            'name' => ucfirst($request->name),
        ]);

        return redirect()->route('tapsadhans.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $tapsadhana = Tapsadhana::findOrFail($id);

        $data['title'] = "Tap sadhana";
        $data['tags'] = "Update";
        $data['record'] = $tapsadhana;
        return view('setting.tap_sadhana_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tapsadhans = Tapsadhana::findOrFail($id); 
        $tapsadhans->update([
            'name' => $request->name,
        ]);

        return redirect()->route('tapsadhans.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $tapsadhans = Tapsadhana::findOrFail($id); // Retrieve specific field 
        $tapsadhans->delete(); // Delete the resource
        return redirect()->route('tapsadhans.index')->with('suc','Deleted successfully'); 
    }
}
