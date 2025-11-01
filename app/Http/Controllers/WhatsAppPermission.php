<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppPerm; // Make sure to import the model
use Illuminate\Http\Request;

use DataTables;

use Illuminate\Support\Facades\DB;

class WhatsAppPermission extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:admin-setting', ['only' => ['index']]);
        $this->middleware('permission:admin-setting', ['only' => ['create','store']]);
        $this->middleware('permission:admin-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:admin-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            $data = WhatsAppPerm::get(); 
            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('status',function($row){
                $status = ($row->status == 1)? "<span class='text-success'>Active</span>" : "<span class='text-danger'>Inactive</span>";
                $status_ = ($row->status == null)? 0 : $row->status; 
                return '<span class="status_" data-ids="'.$status_.'-'.$row->id.'">'.$status.'</span>';
            })
            ->addColumn('action', function($row){
                return '<a href="'.route('whatsapps.edit',['whatsapp' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('whatsapps.delete',['id' => $row->id]).'" class="label label-danger" onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->rawColumns(['status','action'])
            ->make(true);
        }

        $data['title'] = "WhatsApp Msg";
        $data['tags'] = "WhatsApp Msg Details";
        return view('setting.whatsapp_perm_index',$data);

    }


    public function create(){
        $data['title'] = "WhatsApp Msg";
        $data['tags'] = "Add";
        return view('setting.whatsapp_perm_add',$data);
    }


    public function store(Request $request){

        $request->validate([
            'template_name' => 'required|string|max:255|unique:whatsapp_perm',
            'description' => 'required|string',
        ]);

        WhatsAppPerm::create([
            'template_name' => $request->template_name,
            'description' => $request->description,
            'status' => 0,
        ]);

        return redirect()->route('whatsapps.index')->with('suc','Created successfully'); 
    }


    public function edit($id){
 
        $whatsapps = WhatsAppPerm::findOrFail($id);

        $data['title'] = "WhatsApp Msg";
        $data['tags'] = "Update";
        $data['record'] = $whatsapps;
        return view('setting.whatsapp_perm_add',$data);
    }


    public function update(Request $request, $id){
        // Validate incoming request
        $request->validate([
            'template_name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);


        $whatsapps = WhatsAppPerm::findOrFail($id); 
        $whatsapps->update([
            'template_name' => $request->template_name,
            'description' => $request->description,
        ]);

        return redirect()->route('whatsapps.index')->with('suc','Updated successfully'); 
    }

    public function destroy($id){
        $whatsapps = WhatsAppPerm::findOrFail($id); // Retrieve specific field whatsapps
        $whatsapps->delete(); // Delete the resource
        return redirect()->route('whatsapps.index')->with('suc','Deleted successfully'); 
    }


    // status
    public function status(Request $request){

        if($request->ajax()){

            $status = ($request->id[0] == 1)? 0 : 1; 

            $data = DB::table('whatsapp_perm')->where('id','=',$request->id[1])->update([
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
