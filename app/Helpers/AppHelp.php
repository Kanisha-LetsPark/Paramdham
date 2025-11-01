<?php 

namespace App\Helpers;

// DB
use Illuminate\Support\Facades\DB;

use Intervention\Image\Facades\Image;

use App\Models\Accomodation;

use Carbon\Carbon;
class AppHelp {


    protected static $locationId = null;
    protected static $role = null;
    public static function initialize() {
        $selectedLocation = session('selected_location');
        self::$locationId = !empty($selectedLocation)? [$selectedLocation] : session('LetLogAdmin.uLocation');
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


    public static function uploadBase64Photo($base64Image, $prefix = null) {
        
        // Extract base64 string without metadata prefix
        @list($type, $fileData) = explode(';', $base64Image);
        @list(, $fileData) = explode(',', $fileData);

        if (!$fileData) {
            return null;
        }

        // Decode base64 to binary
        $imageData = base64_decode($fileData);

        // Create image from string using Intervention Image
        $image = Image::make($imageData);

        // Resize and compress
        $image->resize(800, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        })->encode('jpg', 75);

        // Generate unique filename
        $fileName = time() . '_' . $prefix . '.jpg';

        // Save path
        $photoPath = public_path('register/photo/' . $fileName);

        // Save image
        $image->save($photoPath);

        return $fileName;
    }



    public static function status($id = null) {
        // Status list with color codes
        $statuses = [
            ['id' => 1, 'name' => 'Confirmed', 'color' => '#28a745'], // Green
            ['id' => 2, 'name' => 'Yet to Confirm', 'color' => '#ffc107'], // Yellow
            ['id' => 3, 'name' => 'Cancelled', 'color' => '#ff0000'], // Red
            ['id' => 4, 'name' => 'Allocated', 'color' => '#ff5e33'],
            ['id' => 5, 'name' => 'Approved', 'color' => '#77980a'],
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
    // public static function generateRegId(){
    //     // Get the last record to determine the next ID
    //     $lastRecord = Accomodation::orderBy('id', 'desc')->first();
    //     // If there are no records, start from 1
    //     if (!$lastRecord) {
    //         return '00001'; // or '00000', depending on your requirement
    //     }
    //     // Get the last RegId, strip the leading '00', and increment
    //     $lastRegId = $lastRecord->reg_id; // Assuming reg_id is the field for RegId
    //     $nextIdNumber = intval(substr($lastRegId, 2)) + 1; // Remove the leading '00' and increment
    //     // Format the new ID with leading zeros to make it 5 characters long
    //     return '00' . str_pad($nextIdNumber, 3, '0', STR_PAD_LEFT);
    // }
    public static function generateRegId(): string {
        return DB::transaction(function () {
            // Extract whole reg_id as number
            $lastReg = DB::table('accomodations')
                ->select(DB::raw("MAX(CAST(reg_id AS UNSIGNED)) as max_id"))
                ->lockForUpdate() 
                ->first();

            $nextIdNumber = ($lastReg->max_id ?? 0) + 1;
            // Always return a 5-digit zero-padded string (e.g. 00001 to 99999)
            return str_pad($nextIdNumber, 5, '0', STR_PAD_LEFT);
        });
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
    public static function events()
    {
        $today = Carbon::today();
        $cutoffDate = $today->copy()->subDays(15); // 15 days ago or earlier

        $sql = DB::table('event_settings as es')
            ->leftJoin('locations as l', 'es.location', '=', 'l.id')
            ->join('accomodations as a', function ($join) {
                $join->on('a.event_id', '=', 'es.event_id');
            })
            ->where(function($q) use ($cutoffDate) {
                $q->where('es.end_internal_date', '<=', $cutoffDate) // 15 days ago or earlier
                ->orWhereNull('es.end_internal_date');           // or end date is null
            })
            ->whereExists(function($sub) {
                $sub->select(DB::raw(1))
                    ->from('accomodations as a2')
                    ->whereRaw('a2.event_id = es.event_id')
                    ->where('a2.status', 6);
            })
            ->select(
                DB::raw('MAX(es.id) as max_id'), // for ordering
                'es.event_name',
                'l.name as location',
                'es.event_id'
            )
            ->groupBy('es.event_id', 'es.event_name', 'l.name')
            ->orderByDesc('max_id');

        $eventIds = self::eventId(); // your custom event filter
        if (!empty($eventIds)) {
            $sql->whereIn('es.event_id', $eventIds);
        }

        $result = $sql->get();

        return $result->isNotEmpty() ? $result : null;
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
        // if(is_array(self::$locationId) && !empty(self::$locationId) && !in_array(self::$role,[7])){
        //     $sql = $sql->whereIn('location',self::$locationId);
        // }
        if(is_array(self::$locationId) && !empty(self::$locationId)){
            $sql = $sql->whereIn('location',self::$locationId);
        }
        $sql = $sql->get();
        if($sql->isNotEmpty()){
            return $sql;
        }
        return null;
    }


    // building id wise get (Not Using)
    public static function roomsOld($buildId){

        $rooms = DB::table('rooms')
            ->leftJoin('gender_settings as gs', 'rooms.gender', '=', 'gs.id')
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
                'gs.name as room_gender',
                'gs.color_code as room_gender_color',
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
                    'room_gender' => $roomGroup->first()->room_gender,
                    'room_gender_color' => $roomGroup->first()->room_gender_color,
                ];

            });

            return $groupedRooms->values(); // Return array of rooms
        }

        return null;
    }

    // Sort
    public static function rooms($buildId,$date=null){
        $rooms = DB::table('rooms');
        $rooms = $rooms->leftJoin('gender_settings as gs', 'rooms.gender', '=', 'gs.id');
        $rooms = $rooms->leftJoin('beds', 'rooms.id', '=', 'beds.room_id');
        $rooms = $rooms->leftJoin('lead_settings as ls', 'rooms.type', '=', 'ls.id');
        $rooms = $rooms->leftJoin('accomodations as a', 'beds.id', '=', 'a.bed_id'); 
        $rooms = $rooms->where('rooms.building_id', '=', $buildId);
        $rooms = $rooms->select(
                'rooms.id as room_id',
                'rooms.name as room_name',
                'beds.id as bed_id',
                'beds.name as bed_name',
                'ls.name as lead_name',
                'ls.color_code as lead_color',
                'a.bed_id as allocated_bed_id',
                'a.is_re_allocated as bed_changed',
                'a.status as a_status',
                'gs.name as room_gender',
                'gs.color_code as room_gender_color',
                DB::raw('DATE(a.allocated_at) as allocation_date'),
                DB::raw('DATE(a.arrival_date) as arrival_date'),
                DB::raw('DATE(a.departure_date) as departure_date'),
        );
        $rooms = $rooms->get();

        if ($rooms->isNotEmpty()) {

            // Group rooms by room_id
            $groupedRooms = $rooms->groupBy('room_id')->map(function ($roomGroup) use ($date) {

                // Sort beds using natural order
                $bedsArray = $roomGroup->whereNotNull('bed_id')->map(function ($bed) use($date) {

                    $isAllocated = false;
                    if (!is_null($bed->allocated_bed_id) && !in_array($bed->a_status, [3, 7, 8])) {
                        if ($date) {
                            // Check if $date falls between arrival and departure
                            $isAllocated = ($date >= $bed->arrival_date && $date <= $bed->departure_date);
                        } else {
                            $isAllocated = true; // Assume occupied if no date is passed
                        }
                    }

                    return [
                        'bed_id' => $bed->bed_id,
                        'bed_name' => $bed->bed_name,
                        'bed_changed' => ($bed->bed_changed == 1) ? 1 : 0,
                        'is_allocated' => $isAllocated,
                        // 'is_allocated' => ($bed->a_status == 7) ? false : !is_null($bed->allocated_bed_id),
                    ];
                })->toArray();

                usort($bedsArray, function ($a, $b) {
                    return strnatcasecmp($a['bed_name'], $b['bed_name']);
                });

                $availableBedsCount = collect($bedsArray)->where('is_allocated', false)->count();

                return [
                    'room_id' => $roomGroup->first()->room_id,
                    'room_name' => $roomGroup->first()->room_name,
                    'beds' => $bedsArray,
                    'bed_count' => count($bedsArray),
                    'avail_bed_count' => $availableBedsCount,
                    'lead_name' => $roomGroup->first()->lead_name,
                    'lead_color' => $roomGroup->first()->lead_color,
                    'room_gender' => $roomGroup->first()->room_gender,
                    'room_gender_color' => $roomGroup->first()->room_gender_color,
                ];
            });

            // Convert to array and sort rooms naturally
            $roomsArray = $groupedRooms->values()->toArray();

            usort($roomsArray, function ($a, $b) {
                return strnatcasecmp($a['room_name'], $b['room_name']);
            });

            return collect($roomsArray);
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