<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Session;

use DataTables;

// Spatie
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{

    public function __construct(){
        $this->middleware('permission:role-list', ['only' => ['index']]);
        $this->middleware('permission:role-add', ['only' => ['create','store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }


    public function index(Request $request){

        // Ajax Table
        if($request->ajax()) {
            $data = Role::All();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    return '<a href="'.route('roles.edit',['role' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('roles.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        // End ajax table

        $data['title'] = "Role";
        $data['tags'] = "Role Details";
        return view('roles.index',$data);
    }

    public function create(){
        $data['title'] = "Role";
        $data['tags'] = "Add";
        $data['permission'] = Permission::get();
        // dd($data);
        return view('roles.add',$data);
    }

    public function store(Request $request){

        $this->validate($request,[
            'name' => 'required|string',
            'permission' => 'required',
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permission'));

        return redirect()->route('roles.index')->with('suc','Role created successfully');

    }

    public function edit($id){

        $data['title'] = "Role";
        $data['tags'] = "Update";
       
        $data['role'] = Role::find($id);
        $data['permission'] = Permission::get();
        $data['rolePermissions'] = DB::table("role_has_permissions")
                                ->where("role_has_permissions.role_id",$id)
                                ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
                                ->all();

        return view('roles.add',$data);
    }

    public function update(Request $request,$id){

        $this->validate($request,[
            'name' => 'required|string',
            'permission' => 'required',
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();
        $role->syncPermissions($request->input('permission'));

        return redirect()->route('roles.index')->with('suc','Role updated successfully');

    }

    public function destroy($id){

        DB::table("roles")->where('id',$id)->delete();
        
        return redirect()->route('roles.index')->with('suc','Role deleted successfully');

    }



}
