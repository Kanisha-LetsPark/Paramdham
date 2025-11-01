<?php 

namespace App\Helpers;

// DB
use Illuminate\Support\Facades\DB;

use Intervention\Image\Facades\Image;

use App\Models\Accomodation;

class AppHelp {


    protected static $locationId = null;
    protected static $role = null;
    public static function initialize() {
        self::$locationId = session('LetLogAdmin.uLocation');
        self::$role = session('LetLogAdmin.uRole');
    }


    // upload photo
    public static function uploadPhoto($image,$p=null){
        
        // Check if the file is provided
        if ($image) {

            $compressedImage = Image::make($image)->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
            })->encode('jpg', 75); // Adjust quality as needed

            // Generate a unique filename
            $fileName = time().'_'.$p.'.' . $image->getClientOriginalExtension();

            // Define the path where the file will be stored
            $photoPath = public_path('register/photo/' . $fileName);

            // Save the compressed image to the specified path
            $compressedImage->save($photoPath);

            // Return the filename (without the path)
            return $fileName;
        }

        // Return null if no image was provided
        return null;
    }


    public static function status($id = null) {
        // Status list with color codes
        $statuses = [
            ['id' => 1, 'name' => 'Confirmed', 'color' => '#28a745'], // Green
            ['id' => 2, 'name' => 'Yet to Confirm', 'color' => '#ffc107'], // Yellow
            ['id' => 3, 'name' => 'Cancelled', 'color' => '#ff0000'], // Red
            ['id' => 4, 'name' => 'Allocated', 'color' => '#ff5e33'],
            ['id' => 5, 'name' => 'Approved', 'color' => '#28a745'],
            ['id' => 6, 'name' => 'CheckedIn', 'color' => '#038C8A'], 
            ['id' => 7, 'name' => 'CheckedOut', 'color' => '#f45766'],
            ['id' => 8, 'name' => 'Allocation Cancelled', 'color' => '#ff0000'], 
        ];
    
        // If ID is provided, search for the matching status
        if ($id !== null) {
            foreach ($statuses as $status) {
                if ($status['id'] == $id) {
                    return ['name' => $status['name'], 'color' => $status['color']]; // Return name and color
                }
            }
            return ["name" => '',"color" => '']; // If ID is not found, return a fallback message
        }
    
        // If no ID is provided, return the full array
        return $statuses;
    }


    // RegId
    public static function generateRegId(){
        // Get the last record to determine the next ID
        $lastRecord = Accomodation::orderBy('id', 'desc')->first();
        // If there are no records, start from 1
        if (!$lastRecord) {
            return '00001'; // or '00000', depending on your requirement
        }
        // Get the last RegId, strip the leading '00', and increment
        $lastRegId = $lastRecord->reg_id; // Assuming reg_id is the field for RegId
        $nextIdNumber = intval(substr($lastRegId, 2)) + 1; // Remove the leading '00' and increment
        // Format the new ID with leading zeros to make it 5 characters long
        return '00' . str_pad($nextIdNumber, 3, '0', STR_PAD_LEFT);
    }

    // associations
    public static function associations($text){
        $data['gurubhakth'] = [
            "Arham Yuva Seva Group",
            "Guru Agna Satsang Group",
            "Parasdham Youth",
            "Shree Uvasaggaharam Bhakti Group",
            "Shasan Prabhavak Group",
            "Divine Drive",
            "Look n Learn Jain Gyan Dham",
            "Soham Mahila Mandal",
            "Sambodhi Satsang",
            "Sankul Committee Member",
            "Soham Seva",
        ];
        return $data[$text];
    }


    // events
    public static function events(){
        
        $sql = DB::table('event_settings as es');
        $sql = $sql->leftJoin('locations as l','es.location','=','l.id');
        $sql = $sql->where('es.status','=',1);
        $sql = $sql->orderBy('es.id','desc');

        // events get based on user locations
        $eventIds = self::eventId();
        if(!empty($eventIds)){
            $sql = $sql->whereIn('es.event_id',$eventIds);
        }

        $sql = $sql->get(['es.event_name','l.name as location','es.event_id']);

        return $sql->isNotEmpty()? $sql : null;
    }

    // event id
    public static function eventId(){
        if(is_array(self::$locationId) && !empty(self::$locationId) && !in_array(self::$role,[7])){
            $sql = DB::table('locations as l')
            ->leftJoin('event_settings as es','l.id','=','es.location')
            ->select('es.event_id')
            ->whereIn('l.id',self::$locationId)
            ->get();
            if($sql->isNotEmpty()){
                return $sql->pluck('event_id');
            }
        }
        return [];
    }


    // Location
    public static function location(){
        $sql = DB::table('locations');
        if(is_array(self::$locationId) && !empty(self::$locationId) && !in_array(self::$role,[7])){
            $sql = $sql->whereIn('id',self::$locationId);
        }
        $sql = $sql->orderBy('name','asc')->get();
        return $sql->isNotEmpty()? $sql : null;
    }

    public static function locationNames($arr){
        $arr = json_decode($arr, true);
        if (is_array($arr) && !empty($arr)) {
            $names = DB::table('locations')
                ->whereIn('id', $arr)
                ->pluck('name');
            if ($names->isNotEmpty()) {
                return implode(', ', $names->toArray());
            }
        }
        return null;
    }
    


    // leads
    public static function types(){
        $sql = DB::table('lead_settings')->get();
        if($sql->isNotEmpty()){
            return $sql;
        }
        return null;
    }


    // Buildings
    public static function buildings(){
        $sql = DB::table('buildings');
        $sql = $sql->select('id','name');
        if(is_array(self::$locationId) && !empty(self::$locationId) && !in_array(self::$role,[7])){
            $sql = $sql->whereIn('location',self::$locationId);
        }
        $sql = $sql->get();
        if($sql->isNotEmpty()){
            return $sql;
        }
        return null;
    }


    // building id wise get 
    public static function rooms($buildId){

        $rooms = DB::table('rooms')
            ->leftJoin('beds', 'rooms.id', '=', 'beds.room_id')
            ->leftJoin('lead_settings as ls', 'rooms.type', '=', 'ls.id')
            ->leftJoin('accomodations as a', 'beds.id', '=', 'a.bed_id') 
            ->where('rooms.building_id', '=', $buildId)
            ->select(
                'rooms.id as room_id',
                'rooms.name as room_name',
                'beds.id as bed_id',
                'beds.name as bed_name',
                'ls.name as lead_name',
                'ls.color_code as lead_color',
                'a.bed_id as allocated_bed_id',
                'a.is_re_allocated as bed_changed',
                'a.status as a_status',
            )
            ->orderBy('ls.id','asc')
            ->get();

        // Check if data exists
        if($rooms->isNotEmpty()) {
            // Group beds by room_id
            $groupedRooms = $rooms->groupBy('room_id')->map(function ($roomGroup) {
                
                $beds = $roomGroup->whereNotNull('bed_id')->map(function ($bed) {
                      return [
                            'bed_id' => $bed->bed_id,
                            'bed_name' => $bed->bed_name,
                            'bed_changed' => ($bed->bed_changed == 1)? 1 : 0,
                            'is_allocated' => ($bed->a_status == 7)? false : !is_null($bed->allocated_bed_id),
                        ];
                })->values(); // Reset array keys

                $availableBedsCount = $beds->where('is_allocated', false)->count();

                return [
                    'room_id' => $roomGroup->first()->room_id,
                    'room_name' => $roomGroup->first()->room_name,
                    'beds' => $beds,
                    'bed_count' => $beds->count(),
                    'avail_bed_count' => $availableBedsCount,
                    'lead_name' => $roomGroup->first()->lead_name,
                    'lead_color' => $roomGroup->first()->lead_color,
                ];

            });

            return $groupedRooms->values(); // Return array of rooms
        }

        return null;
    }


// for logs ----------------------------
    // lead name 
    public static function leadName($id){
        $sql = DB::table('lead_settings')
        ->where('id','=',$id)
        ->first();
        if($sql !== null){
            return $sql->name;
        }
        return ""; 
    }

    // lead name 
    public static function buildingName($id){
        $sql = DB::table('buildings')
        ->where('id','=',$id)
        ->first();
        if($sql !== null){
            return $sql->name;
        }
        return ""; 
    }

    // Room name
    public static function roomName($id){
        $sql = DB::table('rooms')
        ->where('id','=',$id)
        ->first();
        if($sql !== null){
            return $sql->name;
        }
        return ""; 
    }

    // bed name
    public static function bedName($id){
        $sql = DB::table('beds')
        ->where('id','=',$id)
        ->first();
        if($sql !== null){
            return $sql->name;
        }
        return ""; 
    }

    // logs
    public static function log($id, $method,$action=null,$data = null){

        $inputs = [];

        if(is_array($id)){

            $count = count($id);

            for($i=0;$i<$count;$i++){
                $inputs[] = [
                    'acc_id' => $id[$i],
                    'user_id' => session('LetLogAdmin.uId'),
                    'user_name' => session('LetLogAdmin.uName'),
                    'action' => $action,
                    'method' => $method,
                    'data' => is_array($data) ? json_encode($data) : $data,
                    'created_at' => date('Y-m-d H:i:s'),
                ]; 
            }

        } else {

            $inputs = [
                'acc_id' => $id,
                'user_id' => session('LetLogAdmin.uId'),
                'user_name' => session('LetLogAdmin.uName'),
                'action' => $action,
                'method' => $method,
                'data' => is_array($data) ? json_encode($data) : $data,
                'created_at' => date('Y-m-d H:i:s'),
            ];

        }

        DB::table('logs_forms')->insert($inputs);
    }
    

}


// Initialize static variables
AppHelp::initialize();


?>