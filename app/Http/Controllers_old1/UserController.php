<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// model
use App\Models\User;

// Spatie
use Spatie\Permission\Models\Role;

use Session;

use DataTables;

use App\Helpers\AppHelp;

class UserController extends Controller
{

    public function __construct(){
        $this->middleware('permission:user-list', ['only' => ['index']]);
        $this->middleware('permission:user-add', ['only' => ['create','store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit','update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
    }
    

    public function index(Request $request){

        // Ajax Request datatable
        if($request->ajax()){
            $data = DB::table('cms_users as users')
                    ->leftJoin('roles','users.id_cms_privileges','=','roles.id')
                    ->select('users.id','users.name','users.username','users.email','roles.name as role_name','users.status','users.location')
                    ->get();

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status',function($row){
                        $status = ($row->status == 1)? "<span class='text-success'>Active</span>" : "<span class='text-danger'>Inactive</span>";
                        $status_ = ($row->status == null)? 0 : $row->status; 
                        return '<span class="status_users" data-ids="'.$status_.'-'.$row->id.'">'.$status.'</span>';
                    })
                    ->addColumn('username',function($row){
                        return $row->username.' ['.$row->id.']';
                    })
                    ->addColumn('location_name',function($row){
                        return AppHelp::locationNames($row->location);
                    })
                    ->addColumn('action',function($row){
                        return '<a href="'.route('users.edit',['user' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('users.delete',['id' => $row->id]).'"  class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
                    })
                    ->rawColumns(['action','status','location_name','username'])
                    ->make(true);
        }
        // End
        $data['title'] = "User";
        $data['tags'] = "User Details";
        return view('users.index',$data);
    }

    public function create(){

        $data['location'] = AppHelp::location();

        $data['title'] = "User";
        $data['tags'] = "Add";
        $data['roles'] = Role::select('id','name')->get();
        return view('users.add',$data);
    }


    function setData($request){
        return [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_cms_privileges' => $request->roles,
            'status' => 1,
            'location' => json_encode($request->location),
        ];
    }

    public function store(Request $request){

        $this->validate($request,[
            'name' => 'required|string',
            'username' => 'required|unique:cms_users,username',
            'email' => 'nullable|unique:cms_users',
            'password' => 'required',
            'roles' => 'required',
            'location' => 'required|array', 
            'location.*' => 'exists:locations,id' 
        ]);

        $user = User::create($this->setData($request));

        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')
        ->with('suc','User created successfully');

    }

    public function edit($id){

        $user = User::find($id);

        $data['location'] = AppHelp::location();

        $data['title'] = "User";
        $data['tags'] = "Update";
        $data['record'] = $user;
        $data['roles'] = Role::select('id','name')->get();
        $data['userRole'] = $user->roles->pluck('id','id')->all();
        return view('users.add',$data);
    }

    public function update(Request $request,$id){

        // If password requested changes
        if($request->isPwd){

            $this->validate($request,[
                'name' => 'required|string',
                'username' => 'required',
                'password' => 'required',
                'roles' => 'required',
                'location' => 'required|array'
            ]);
        }

        $this->validate($request,[
            'name' => 'required|string',
            'username' => 'required',
            'roles' => 'required',
            'location' => 'required|array'
        ]);

        $update = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'id_cms_privileges' => $request->roles,
            'location' => json_encode($request->location),
        ];

        if($request->isPwd){
            $update = [
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'id_cms_privileges' => $request->roles,
                'location' => json_encode($request->location),
            ];
        }

        $user = User::find($id);

        $user->update($update);

        DB::table('model_has_roles')->where('model_id',$id)->delete();

        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')->with('suc','User updated successfully');

    }

    public function destroy($id){

        User::find($id)->delete();
        
        return redirect()->route('users.index')->with('suc','User deleted successfully');

    }

    public function status(Request $request){

        if($request->ajax()){

            $status = ($request->id[0] == 1)? 0 : 1; 

            $data = DB::table('cms_users')->where('id','=',$request->id[1])->update([
                'status' => $status
            ]);

            if($data){
                return response()->json([
                    'status' => 1
                ]);
            }

            return response()->json([
                'status' => 0
            ]);

        }

    }



}
