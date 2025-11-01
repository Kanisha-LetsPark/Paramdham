<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Session;

use DataTables;

class PermissionController extends Controller
{

    public function __construct(){
        $this->middleware('permission:perm-list', ['only' => ['index']]);
        $this->middleware('permission:perm-add', ['only' => ['create','store']]);
        $this->middleware('permission:perm-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:perm-delete', ['only' => ['destroy']]);
    }
    

    public function index(Request $request){

        // Ajax Table
        if($request->ajax()) {
            $data = DB::table('permissions')
                    ->select('id','name','description')
                    ->orderBy('id','desc')
                    ->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    return '<a href="'.route('permissions.edit',['permission' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('permissions.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        // End ajax table

        $data['title'] = "Permission";
        $data['tags'] = "Permission Details";
        return view('permission.index',$data);
    }

    public function create(){
        $data['title'] = "Permission";
        $data['tags'] = "Add";
        return view('permission.add',$data);
    }


    function setData($request){
        return [
            'name' => $request->name,
            'guard_name' => 'web',
            'description' => $request->description,
        ];
    }

    public function store(Request $request){

        $this->validate($request,[
            'name' => 'required|string|unique:permissions',
        ]);

        if(DB::table('permissions')->insert($this->setData($request))){
            Session::flash('suc', "Created successfully");
            return redirect()->route('permissions.index');
        }

        Session::flash('warn', "Oops something went wrong");
        return redirect()->route('permissions.index');

    }

    public function edit($id){
        $data['title'] = "Permission";
        $data['tags'] = "Update";
        $data['record'] = DB::table('permissions')->find($id);
        return view('permission.add',$data);
    }

    public function update(Request $request,$id){

        $this->validate($request,[
            'name' => 'required|string',
        ]);

        if(DB::table('permissions')->where('id','=',$id)->update($this->setData($request))){
            Session::flash('suc', "Updated successfully");
            return redirect()->route('permissions.index');
        }

        Session::flash('warn', "Oops something went wrong");
        return redirect()->route('permissions.index');
    }

    public function destroy($id){
        if(DB::table('permissions')->where('id','=',$id)->delete()){
            Session::flash('suc', "Deleted successfully");
            return redirect()->route('permissions.index');
        }
        Session::flash('warn', "Oops something went wrong");
        return redirect()->route('permissions.index');
    }


}
