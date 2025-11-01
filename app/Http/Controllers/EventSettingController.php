<?php

namespace App\Http\Controllers;

use App\Models\EventSetting; // Make sure to import the model
use App\Models\InputFieldSetting as FieldSetting;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\DB;

use DataTables;

use App\Helpers\AppHelp;

class EventSettingController extends Controller
{
 

    public function __construct(){
        $this->middleware('permission:event-setting', ['only' => ['index']]);
        $this->middleware('permission:event-setting', ['only' => ['create','store']]);
        $this->middleware('permission:event-setting', ['only' => ['edit','update']]);
        $this->middleware('permission:event-setting', ['only' => ['destroy']]);
    }

    public function index(Request $request){

        if($request->ajax()){
            
            $data = DB::table('event_settings as es');
            $data = $data->leftJoin('locations as l','es.location','=','l.id');
            $data = $data->select('es.*','l.name as location_name');

            // get event from user location wise
            $eventIds = AppHelp::eventId();
            if(!empty($eventIds)){
                $data = $data->whereIn('es.event_id',$eventIds);
            }

            $data = $data->get();

            return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('form_link', function($row){
                return '<a href='.route('reg_form',['event' => $row->event_id]).' target="_blank" >'.route('reg_form',['event' => $row->event_id]).'</a>  <button class="label label-info btn-copy" data-link='.route('reg_form',['event' => $row->event_id]).'>Copy Link</button>';
            })
            ->addColumn('status',function($row){
                $status = ($row->status == 1)? "<span class='text-success'>Active</span>" : "<span class='text-danger'>Inactive</span>";
                $status_ = ($row->status == null)? 0 : $row->status; 
                return '<span class="status_" data-ids="'.$status_.'-'.$row->id.'">'.$status.'</span>';
            })
            ->addColumn('action', function($row){
                return '<a href="'.route('events.edit',['event' => $row->id]).'" class="label label-info">Edit</a> | <a href="'.route('events.delete',['id' => $row->id]).'" class="label label-danger"  onclick="return confirm(`Are you sure to delete?`)">Delete</a>';
            })
            ->addColumn('archive', function($row){
                $checked = $row->archive == 1 ? 'checked' : '';
                return '<label class="switch">
                            <input type="checkbox" class="toggle-archive" data-id="'.$row->id.'" '.$checked.'>
                            <span class="slider round"></span>
                        </label>';
            })
            ->rawColumns(['archive','action','status','form_link'])
            ->make(true);
        }

        $data['title'] = "Events";
        $data['tags'] = "Events Details";
        return view('events.index',$data);

    }


    public function create(){
        $data['fields'] = FieldSetting::get(); 

        $data['location'] = AppHelp::location();

        $data['title'] = "Events";
        $data['tags'] = "Add";
        return view('events.add',$data);
    }

    public function generateUniqueEventId(){
        do {
            // Generate a 6-digit random number
            $unique_id = random_int(100000, 999999);
        } while (EventSetting::where('event_id', $unique_id)->exists());
        return $unique_id;
    }
    


    public function store(Request $request)
    {
        $request->validate([
            'event_name'        => 'required|string|max:255|unique:event_settings',
            'event_short_code'  => 'nullable|string|max:255|unique:event_settings',
            'location'          => 'required|string|max:255',
            'fields'            => 'required',
            'header_name'       => 'nullable',
            'header_logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'header_subtext'    => 'nullable',
            'header_subtext2'   => 'nullable',
            'header_subtext3'   => 'nullable',
            'notes'             => 'nullable',
            'start_internal_date' => 'nullable|date',
            'end_internal_date'   => 'nullable|date|after_or_equal:start_internal_date',
        ]);

        $imageName = null;
        if ($request->hasFile('header_logo')) {
            $imageName = time().'.'.$request->header_logo->extension();  
            $request->header_logo->move(public_path('events'), $imageName);
        }

        // Event Id
        $eventId = $this->generateUniqueEventId();

        EventSetting::create([
            'event_id'            => $eventId,
            'event_name'          => ucfirst($request->event_name),
            'event_short_code'    => $request->event_short_code,
            'location'            => $request->location,
            'form_fields'         => json_encode($request->fields),
            'header_name'         => $request->header_name,
            'header_logo'         => $imageName,
            'header_subtext'      => $request->header_subtext,
            'header_subtext2'     => $request->header_subtext2,
            'header_subtext3'     => $request->header_subtext3,
            'notes'               => $request->notes,
            'start_internal_date' => $request->start_internal_date,
            'end_internal_date'   => $request->end_internal_date,
            'status'              => 1
        ]);

        return redirect()->route('events.index')->with('suc', 'Created successfully'); 
    }


    public function edit($id){
 
        $data['fields'] = FieldSetting::get(); 

        $EventSetting = EventSetting::findOrFail($id);

        $data['location'] = AppHelp::location();

        $data['title'] = "Events";
        $data['tags'] = "Update";
        $data['record'] = $EventSetting;
        Log::info("EventSetting:".$EventSetting);
        $data['form_fields'] = !empty($EventSetting->form_fields)? json_decode($EventSetting->form_fields) : [];
        return view('events.add',$data);
    }


    public function update(Request $request, $id)
    {
        // Validate incoming request
        $request->validate([
            'event_name'        => 'required|string|max:255',
            'event_short_code'  => 'nullable|string|max:255',
            'start_at'          => 'required',
            'end_at'            => 'required',
            'location'          => 'required|string|max:255',
            'fields'            => 'required',
            'header_name'       => 'nullable',
            'header_logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'header_subtext'    => 'nullable',
            'header_subtext2'   => 'nullable',
            'header_subtext3'   => 'nullable',
            'notes'             => 'required',
            'start_internal_date' => 'nullable|date',
            'end_internal_date'   => 'nullable|date|after_or_equal:start_internal_date',
        ]); 

        $EventSetting = EventSetting::findOrFail($id); 

        $imageName = $EventSetting->header_logo;

        if ($request->file('header_logo')) {
            $imageName = time().'.'.$request->header_logo->extension();  
            $request->header_logo->move(public_path('events'), $imageName);

            // Remove old
            if (!empty($EventSetting->header_logo) && file_exists(public_path('events/'.$EventSetting->header_logo))) {
                unlink(public_path('events/'.$EventSetting->header_logo));
            }
        }

        $EventSetting->update([
            'event_name'          => ucfirst($request->event_name),
            'event_short_code'    => $request->event_short_code,
            'start_at'            => $request->start_at,
            'end_at'              => $request->end_at,
            'is_start_end'        => $request->is_start_end == 1 ? 1 : 0,
            'location'            => $request->location,
            'form_fields'         => json_encode($request->fields),
            'header_name'         => $request->header_name,
            'header_logo'         => $imageName,
            'header_subtext'      => $request->header_subtext,
            'header_subtext2'     => $request->header_subtext2,
            'header_subtext3'     => $request->header_subtext3,
            'notes'               => $request->notes,
            'start_internal_date' => $request->start_internal_date,
            'end_internal_date'   => $request->end_internal_date,
        ]);

        return redirect()->route('events.index')->with('suc','Updated successfully'); 
    }


    public function destroy($id){
        $EventSetting = EventSetting::findOrFail($id); // Retrieve specific field setting
        // Remove old
        if(file_exists(public_path('events/'.$EventSetting->header_logo)) && !empty($EventSetting->header_logo)){
            unlink(public_path('events/'.$EventSetting->header_logo));
        }
        $EventSetting->delete(); // Delete the resource
        return redirect()->route('events.index')->with('suc','Deleted successfully'); 
    }


    public function status(Request $request){

        if($request->ajax()){

            $status = ($request->id[0] == 1)? 0 : 1; 

            $EventSetting = EventSetting::findOrFail($request->id[1]); 

            $data = $EventSetting->update([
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

    public function updateArchive(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'archive' => 'required|boolean',
        ]);

        DB::table('event_settings')
            ->where('id', $request->id)
            ->update(['archive' => $request->archive]);

        return response()->json(['success' => true]);
    }

}
