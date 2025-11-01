<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Helpers\AppHelp;
use App\Helpers\WhatsApp;

class AllocateRoomController extends Controller
{


    protected $user_id = null;
    public function __construct(){
        $this->middleware(function($request,$next){
            $this->user_id = session('LetLogAdmin.uId');
            return $next($request);
        });
    }
        
    // get rooms base on building id
    public function rooms(Request $request){

        if($request->ajax()){

            $builId = $request->buildId;

            $date = $request->date;
            $date = !empty($date)? date('Y-m-d',strtotime($date)) : null;

            $rooms = AppHelp::rooms($builId,$date);

            if(!empty($rooms)){

                return response()->json([
                    'status' => 1,
                    'data' => $rooms
                ]);

            }


            return response()->json([
                'status' => 0,
                'message' => 'Room/Beds are not added!'
            ]);


        }

    }

    // check status of accomodation
    public function accCheckStatus(Request $request)
    {
        if ($request->ajax()) {
            $users = $request->users;
            $status = [2, 3, 7];
    
            // 1. Check if any selected records have status in [2, 3, 7]
            $sql = DB::table('accomodations')
                ->whereIn('id', $users)
                ->whereIn('status', $status)
                ->exists();
    
            if($sql) {
                return response()->json([
                    'status' => 0,
                    'continue' => 0,
                    'message' => "Please select confirmed records only"
                ]);
            }

            // 2. Check if any record is NOT marked as 'Required'
            $notRequiredCheck = DB::table('accomodations')
                ->whereIn('id', $users)
                ->where(function($q) {
                    $q->whereNull('accomodation')
                    ->orWhere('accomodation', '!=', 'Required');
                })
                ->exists();

            if($notRequiredCheck) {
                return response()->json([
                    'status' => 0,
                    'continue' => 1,
                    'message' => "Please select only records where accommodation 🏠 is required."
                ]);
            }
                
            return response()->json([
                'status' => 1,
                'message' => "Record does not exist with status 2 or 3"
            ]);
        }
    }

    public function checkStatus(Request $request){
        if ($request->ajax()) {

            $ids = $request->ids;
            $status = $request->status;
            $status_name = $request->status_name;
    
            // Query to check if any record with the given status exists
            $sql = DB::table('accomodations')
                ->whereIn('id', $ids)
                ->whereIn('status', $status)
                ->exists();
    
            if ($sql) {
                return response()->json([
                    'status' => 0,
                    'message' => $status_name,
                ]);
            }
            
            return response()->json([
                'status' => 1,
                'message' => "Record does not exist"
            ]);
        }
    }
    


    // allocate bed
    public function allocate(Request $request){

        if($request->ajax()){

            // Validate request data
            $request->validate([
                'beds' => 'required|array',
                'users' => 'required|array',
            ]);

            $beds = $request->input('beds');
            $users = $request->input('users');

            // Check if number of users and beds match
            if (count($beds) !== count($users)) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Please select beds according to each user'
                ]);
            }

            // Iterate over users and assign each a bed
            foreach ($users as $index => $userId) {

                $bedString = $beds[$index];

                // Explode the bed string into components
                list($buildingId, $roomId, $bedId) = explode('-', $bedString);


                // Check if the user already has a bed allocated
                $is_re_allocated = DB::table('accomodations')
                ->where('id', '=', $userId)
                ->value('bed_id') ? 1 : 0;
                // End

                // Here you can update your database accordingly
                DB::table('accomodations')
                ->where('id','=',$userId)
                ->update([
                    'bed_id' => $bedId,
                    'room_id' => $roomId,
                    'building_id' => $buildingId,
                    'allocated_at' => now(),
                    'allocated_by' => $this->user_id,
                    'is_re_allocated' => $is_re_allocated,
                    'status' => 4, // allocated
                ]);


                // logs
                $buildingName = AppHelp::buildingName($buildingId);
                $roomName = AppHelp::roomName($roomId);
                $bedName = AppHelp::bedName($bedId);
                AppHelp::log($userId,'Update','Allocated',[
                    'bed_name' => $bedName,
                    'room_name' => $roomName,
                    'building_name' => $buildingName,
                    'is_re_allocated' => $is_re_allocated,
                ]);

            }


            // send whatsapp
            // WhatsApp::roomAllocated($users);

            return response()->json([
                'status' => 1,
                'message' => 'Allocated successfully'
            ]);



        }

    }



}
