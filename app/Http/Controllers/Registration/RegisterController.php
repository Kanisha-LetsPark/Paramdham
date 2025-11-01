<?php

namespace App\Http\Controllers\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use App\Models\Accomodation;

use App\Models\RegisterType;
use App\Models\Designation;
use App\Models\Tapsadhana;
use App\Models\Zonecenter;
use App\Models\Sevak;

use Intervention\Image\Facades\Image;

use App\Helpers\AppHelp;
use App\Helpers\WhatsApp;

class RegisterController extends Controller
{


    // event data
    public function events($eventId){
        return DB::table('event_settings as e')
            ->leftJoin('locations as l','e.location','=','l.id')
            ->where('e.event_id','=',$eventId)
            ->first(['e.event_name','l.name as location_name']);
    }
    

    public function index(Request $request){

        $event = $request->event;

        if(empty($event)){
            abort(404);
        }   


        $sql = DB::table('event_settings')
            ->where('event_id','=',$event)
            ->first();
        if($sql !== null){
            if($sql->status == 0){
                abort(404);
            }
        }

        $data['fields'] = !empty($sql->form_fields)? json_decode($sql->form_fields) : [];

        // dd($data);

        $data['record'] = $sql;

        $data['gurubhakth'] = AppHelp::associations('gurubhakth');

        $data['regTypes'] = RegisterType::get();
        $data['designations'] = Designation::get();
        $data['tapsadhana'] = Tapsadhana::get();
        $data['zones'] = Zonecenter::get()->groupBy('zone');
        $data['sevak'] = Sevak::get();

        $data['title'] = "Register";

        // return view('registration.register',$data);

        $response = response()->view('registration.register', $data);
        $response->headers->remove('X-Frame-Options');
        // $response->headers->set('X-Frame-Options', 'ALLOWALL');
        return $response;



        // $content = view('registration.register',$data)->render();

        // return response($content)
        //     ->header('X-Frame-Options', 'ALLOWALL');

    }

    // store
    public function store(Request $request){

        if($request->ajax()){

            // Sanitize null
            $request->merge([
                'seva_types' => array_filter($request->input('seva_types', []), function ($val) {
                    return is_string($val) && trim($val) !== '';
                })
            ]);

            // Define validation rules
            $validator = Validator::make($request->all(), [
                'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',  // max is in kilobytes => 4096 KB = 4 MB
                'fname' => 'nullable|string|max:255',
                'lname' => 'nullable|string|max:255',
                'gender' => 'nullable|in:Male,Female',
                'age' => 'nullable|integer|min:0',
                'address' => 'nullable|string|max:255',
                'address1' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'zipcode' => 'nullable',
                'mobile' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'emobile' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'relationship' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'marital' => 'nullable|string|max:255',
                'education' => 'nullable|string|max:255',
                'name_dlaw' => 'nullable|string|max:255',
                'name_inlaw' => 'nullable|string|max:255',
                'photo_dlaw' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
                'photo_inlaw' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
                'mobile_dlaw' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'mobile_inlaw' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'age_dlaw' => 'nullable|integer|min:0',
                'age_mlaw' => 'nullable|integer|min:0',
                'occupation' => 'nullable|string|max:255',
                'association' => 'nullable|string|max:255',
                'member' => 'nullable|string|max:255',
                'agency_name' => 'nullable|string|max:255',
                'visit_purpose' => 'nullable|string|max:255',
                'duration' => 'nullable|in:Short Term,Long Stay',
                'accomodation' => 'nullable|string|max:255',  // Corrected this rule
                'participated' => 'nullable|string',
                'participated_val' => 'nullable|string',
                'expected' => 'nullable|string',
                'specific_learn' => 'nullable|string',
                'reg_type' => 'nullable|string',
                'studied' => 'nullable|string',
                'studied_val' => 'nullable|string',
                'part_sadhana' => 'nullable|string',
                'goal_sadhana' => 'nullable|string',
                'designation' => 'nullable|string',
                'zone_center' => 'nullable|string',
                'sanidhya_before' => 'nullable|string',
                'sanidhya_before_val' => 'nullable|string',
                'sangh_name' => 'nullable|string',
                'tap_sadhana' => 'nullable|string',
                'tap_sadhana_val' => 'nullable|string',
                'seva_types' => 'nullable|array',
                'seva_types.*' => 'string|max:255',
                'seva_skills' => 'nullable|string',
                'seva_why' => 'nullable|string',
                'total_people' => 'nullable|integer|min:0',
                'total_people_arrive' => 'nullable|integer',
                'pname.*' => 'nullable|string|max:255',
                'page.*' => 'nullable|integer|min:0',
                'pgender.*' => 'nullable|in:Male,Female',
                'pmobile.*' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'arrival_date' => 'nullable',
                'departure_date' => 'nullable',
                'checkbox' => 'nullable|in:on',
            ],[
                'mobile.*.regex' => 'The Person Registered phone number must be a valid 10-digit Indian number or a valid international number.',
                'emobile.*.regex' => 'The Person Emergency contact number must be a valid 10-digit Indian number or a valid international number.',
                'mobile_dlaw.*.regex' => 'The Person Registered phone number must be a valid 10-digit Indian number or a valid international number.',
                'mobile_inlaw.*.regex' => 'The Person Registered phone number must be a valid 10-digit Indian number or a valid international number.',
                'pmobile.*.regex' => 'The People phone number must be a valid 10-digit Indian number or a valid international number.',
            ]);
        
            // Check if validation fails
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'errors' => $validator->errors()
                ]);
            }

            // Event Id
            $event_id = $request->event_id;
            $source = "EFORM";

            // Check if already reg
            $check_dup = Accomodation::where('event_id', $event_id)
                ->where('mobile', $request->mobile)
                ->where('fname', $request->fname)
                ->where('age', $request->age)
                ->exists();

            if ($check_dup) {
                return response()->json([
                    'status' => 2,
                    'message' => "Duplicate data exists"
                ]);
            }

            // End

            // RegId
            $regId = AppHelp::generateRegId();
        
            // Get validated data
            $validatedData = $validator->validated();
        
            // Upload the photo if present
            $photoFileName = null;
            if ($request->hasFile('photo')) {
                $photoFileName = AppHelp::uploadPhoto($request->file('photo'),'p');
            }
            else if ($request->has('photo_capture')) {
                // photo captured
                $photoInput = $request->input('photo_capture');
                if (str_starts_with($photoInput, 'data:image')) {
                    // Handle Base64 upload
                    $photoFileName = AppHelp::uploadBase64Photo($photoInput, 'p');
                } 
            }

            // Upload the photo of Daughter In-Law
            $photoFileNameDlaw = null;
            if ($request->hasFile('photo_dlaw')) {
                $photoFileNameDlaw = AppHelp::uploadPhoto($request->file('photo_dlaw'),'dlaw');
            }

            // Upload the photo of In-Laws
            $photoFileNameInlaw = null;
            if ($request->hasFile('photo_inlaw')) {
                $photoFileNameInlaw = AppHelp::uploadPhoto($request->file('photo_inlaw'),'inlaw');
            }

            // if other value types
            $members = $validatedData['member'] ?? null;
            $members = ($members == 'Other')? $request->other_value : $members;

            $arrival_date = $validatedData['arrival_date'] ?? null;
            $arrival_date = ($arrival_date != null)? date('Y-m-d H:i:s',strtotime($arrival_date)) : null;

            $deprature_date = $validatedData['departure_date'] ?? null;
            $deprature_date = ($deprature_date != null)? date('Y-m-d H:i:s',strtotime($deprature_date)) : null;

            $participated = $validatedData['participated'] ?? null;
            $participated = ($participated == 'Yes')? $request->participated_val : $participated;

            $reg_type = $validatedData['reg_type']?? null;

            $studied = $validatedData['studied']?? null;
            $studied = ($studied == 'Yes')? $request->studied_val : $studied;
    
            $part_sadhana = $validatedData['part_sadhana']?? null;
            $goal_sadhana = $validatedData['goal_sadhana']?? null;
            $designation = $validatedData['designation']?? null;
            $zone_center = $validatedData['zone_center']?? null;

            $sanidhya_before = $validatedData['sanidhya_before']?? null;
            $sanidhya_before = ($sanidhya_before == 'Yes')? $request->sanidhya_before_val : $sanidhya_before;
      
            $sangh_name = $validatedData['sangh_name']?? null;

            $tap_sadhana = $validatedData['tap_sadhana']?? null;
            $tap_sadhana = !empty($tap_sadhana)? $tap_sadhana : $request->tap_sadhana_val;

            $selectedSevas = $request->seva_types; // array from form
            $commaSeparatedSeva = is_array($selectedSevas) ? implode(',', $selectedSevas) : null;


            // Total people if self arranged
            $total_people = 0;
            if(!empty($validatedData['accomodation']) && $validatedData['accomodation'] != "Required"){
                $total_people = $validatedData['total_people_arrive']?? null;
            }

        
            // Insert data into 'accomodation' table
            $accomodation = new Accomodation();
            $accomodation->event_id = $event_id;
            $accomodation->source = $source;
            $accomodation->reg_id = $regId;
            $accomodation->photo = $photoFileName;
            $accomodation->fname = $validatedData['fname'] ?? null;
            $accomodation->lname = $validatedData['lname'] ?? null;
            $accomodation->gender = $validatedData['gender'] ?? null;
            $accomodation->age = $validatedData['age'] ?? null;
            $accomodation->address = $validatedData['address'] ?? null;
            $accomodation->address1 = $validatedData['address1'] ?? null;
            $accomodation->city = $validatedData['city'] ?? null;
            $accomodation->state = $validatedData['state'] ?? null;
            $accomodation->zipcode = $validatedData['zipcode'] ?? null;
            $accomodation->mobile = $validatedData['mobile'] ?? null;

            $accomodation->emobile = $validatedData['emobile'] ?? null;
            $accomodation->relationship = $validatedData['relationship'] ?? null;
            $accomodation->email = $validatedData['email'] ?? null;
            $accomodation->marital = $validatedData['marital'] ?? null;
            $accomodation->education = $validatedData['education'] ?? null;
            $accomodation->occupation = $validatedData['occupation'] ?? null;

            $accomodation->association = $validatedData['association'] ?? null;
            $accomodation->member = $members;
            $accomodation->agency_name = $validatedData['agency_name'] ?? null;
            $accomodation->visit_purpose = $validatedData['visit_purpose'] ?? null;
            $accomodation->duration = $validatedData['duration'] ?? null;
            $accomodation->accomodation = $validatedData['accomodation'] ?? null;
            $accomodation->total_people = $validatedData['total_people'] ?? $total_people;
            $accomodation->arrival_date = $arrival_date;
            $accomodation->departure_date = $deprature_date;
            $accomodation->checkbox = isset($validatedData['checkbox']) ? true : false;

            $accomodation->participated = $participated;
            $accomodation->expected = $validatedData['expected'] ?? null;
            $accomodation->specific_learn = $validatedData['specific_learn'] ?? null;

            $accomodation->reg_type = $reg_type;
            $accomodation->studied = $studied;
            $accomodation->part_sadhana = $part_sadhana;
            $accomodation->goal_sadhana = $goal_sadhana;
            $accomodation->designation = $designation;
            $accomodation->zone_center = $zone_center;
            $accomodation->sanidhya_before = $sanidhya_before;
            $accomodation->sangh_name = $sangh_name;
            $accomodation->tap_sadhana = $tap_sadhana;

            $accomodation->name_dlaw = $validatedData['name_dlaw'] ?? null;
            $accomodation->name_inlaw = $validatedData['name_inlaw'] ?? null;
            $accomodation->photo_dlaw = $photoFileNameDlaw;
            $accomodation->photo_inlaw = $photoFileNameInlaw;
            $accomodation->mobile_dlaw = $validatedData['mobile_dlaw'] ?? null;
            $accomodation->mobile_inlaw = $validatedData['mobile_inlaw'] ?? null;
            $accomodation->age_dlaw = $validatedData['age_dlaw'] ?? null;
            $accomodation->age_mlaw = $validatedData['age_mlaw'] ?? null;

            $accomodation->seva_types = $commaSeparatedSeva;
            $accomodation->seva_skills = $validatedData['seva_skills'] ?? null;
            $accomodation->seva_why = $validatedData['seva_why'] ?? null;
            


            // default
            $accomodation->segregate = 4; // General Bhavik
            $accomodation->status = 2; // yet to confirm

        
            // Save the accomodation
            $accomodation->save();

            // Send WhatsApp if event ID matches
            $eventData = $this->events($event_id);
            if($eventData !== null){
              $phone = $validatedData['mobile'] ?? null;
                if (!empty($phone)) {
                    WhatsApp::formSubmit($phone, $regId,$eventData->event_name,$eventData->location_name);
                } else {
                    \Log::warning("WhatsApp message not sent: mobile number missing", [
                        'reg_id' => $regId,
                        'event_id' => $event_id,
                    ]);
                }
            } else {
                \Log::warning("WhatsApp message not sent: missing event data", [
                    'reg_id' => $regId,
                    'event_id' => $event_id,
                ]);
            }
            
            // if (in_array($event_id, ["379960"])) {
            //     $phone = $validatedData['mobile'] ?? null;

            //     if (!empty($phone)) {
            //         WhatsApp::formSubmit($phone, $regId);
            //     } else {
            //         \Log::warning("WhatsApp message not sent: mobile number missing", [
            //             'reg_id' => $regId,
            //             'event_id' => $event_id,
            //         ]);
            //     }
            // }
            // End

        
            // Insert the people data into 'accomodation_people' table
            if (!empty($validatedData['pname']) && $validatedData['total_people'] > 0) {

                $peopleData = []; 

                $time = date('Y-m-d H:i:s');

                foreach ($validatedData['pname'] as $index => $name) {

                    // Initialize photo filename
                    $photoFileName = null;

                    // Check if photo exists for the current index
                    if($request->hasFile('pphoto') && $request->file('pphoto')[$index]) {
                        // Upload the photo and get the filename
                        $photoFileName = AppHelp::uploadPhoto($request->file('pphoto')[$index],'p'.$index);
                    }

                    // Prepare the person data for batch insertion
                    $peopleData[] = [
                        'event_id' => $event_id,
                        'source' => $source,
                        'reg_id' => $regId, // Generate RegId
                        'photo' => $photoFileName,
                        'fname' => $name,
                        'age' => $validatedData['page'][$index] ?? null,
                        'gender' => $validatedData['pgender'][$index] ?? null,
                        'mobile' => $validatedData['pmobile'][$index] ?? null,
                        'address' => $validatedData['address'] ?? null,

                        'emobile' => $validatedData['emobile'] ?? null,
                        'relationship' => $validatedData['relationship'] ?? null,
                        'email' => $validatedData['email'] ?? null,
                        'marital' => $validatedData['marital'] ?? null,
                        'education' => $validatedData['education'] ?? null,
                        'occupation' => $validatedData['occupation'] ?? null,

                        'address1' => $validatedData['address1'] ?? null,
                        'city' => $validatedData['city'] ?? null,
                        'state' => $validatedData['state'] ?? null,
                        'zipcode' => $validatedData['zipcode'] ?? null,
                        'association' => $validatedData['association'] ?? null,
                        'member' => $members,
                        'agency_name' => $validatedData['agency_name'] ?? null,
                        'visit_purpose' => $validatedData['visit_purpose'] ?? null,
                        'duration' => $validatedData['duration'] ?? null,
                        'accomodation' => $validatedData['accomodation'] ?? null,
                        'participated' => $participated,
                        'expected' => $validatedData['expected'] ?? null,
                        'specific_learn' => $validatedData['specific_learn'] ?? null,

                        'reg_type' => $reg_type,
                        'studied' => $studied,
                        'part_sadhana' => $part_sadhana,
                        'goal_sadhana' => $goal_sadhana,
                        'designation' => $designation,
                        'zone_center' => $zone_center,
                        'sanidhya_before' => $sanidhya_before,
                        'sangh_name' => $sangh_name,
                        'tap_sadhana' => $tap_sadhana,

                        'name_dlaw' => $validatedData['name_dlaw'] ?? null,
                        'name_inlaw' => $validatedData['name_inlaw'] ?? null,
                        'photo_dlaw' => $photoFileNameDlaw,
                        'photo_inlaw' => $photoFileNameInlaw,
                        'mobile_dlaw' => $validatedData['mobile_dlaw'] ?? null,
                        'mobile_inlaw' => $validatedData['mobile_inlaw'] ?? null,
                        'age_dlaw' => $validatedData['age_dlaw'] ?? null,
                        'age_mlaw' => $validatedData['age_mlaw'] ?? null,

                        'seva_types' => $commaSeparatedSeva,
                        'seva_skills' => $validatedData['seva_skills'] ?? null,
                        'seva_why' => $validatedData['seva_why'] ?? null,

                        // 'total_people' => $validatedData['total_people'] ?? null,
                        'arrival_date' => $arrival_date,
                        'departure_date' => $deprature_date,
                        'checkbox' => isset($validatedData['checkbox']) ? true : false,
                        'created_at' => $time, // If you are using timestamps
                        'updated_at' => $time, // If you are using timestamps,
                        // default
                        'segregate' => 4, // General Bhavik
                        'status' => 2, // yet to confirm
                    ];
                }

                // Perform batch insertion if there's data to insert
                if (!empty($peopleData)) {
                    Accomodation::insert($peopleData); // Batch insert
                }


            }
        
            return response()->json([
                'status' => 1,
                'message' => 'Data has been saved successfully'
            ]);


        }

    }
    


}
