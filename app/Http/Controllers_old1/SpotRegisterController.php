<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


use App\Models\Accomodation;

use Intervention\Image\Facades\Image;

use App\Helpers\AppHelp;

class SpotRegisterController extends Controller
{
    
    public function __construct(){
        $this->middleware('permission:spot-register', ['only' => ['index']]);
        $this->middleware('permission:spot-register', ['only' => ['create','store']]);
        $this->middleware('permission:spot-register', ['only' => ['edit','update']]);
        $this->middleware('permission:spot-register', ['only' => ['destroy']]);
    }


    public function events(Request $request){

        $data['events'] = AppHelp::events();

        $data['title'] = "Events";
        $data['tags'] = "Events";
        return view('registration.events',$data);
    }




    public function index(Request $request,$event=null){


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

        $data['title'] = "Spot Register";
        $data['tags'] = "Spot Register";
        return view('registration.spot_register',$data);
    }

    // store
    public function store(Request $request){

        if($request->ajax()){

            // Define validation rules
            $validator = Validator::make($request->all(), [
                // 'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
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
                'association' => 'nullable|string|max:255',
                'member' => 'nullable|string|max:255',
                'agency_name' => 'nullable|string|max:255',
                'visit_purpose' => 'nullable|string|max:255',
                'duration' => 'nullable|in:Short Term,Long Stay',
                'accomodation' => 'nullable|string|max:255',  // Corrected this rule
                'total_people' => 'nullable|integer|min:0',
                'pname.*' => 'nullable|string|max:255',
                'page.*' => 'nullable|integer|min:0',
                'pgender.*' => 'nullable|in:Male,Female',
                'pmobile.*' => 'nullable|regex:/^(\+?\d{1,4}[\s\-]?)?(\(?\d{1,4}\)?[\s\-]?)?[\d\s\-]{7,15}$/',
                'arrival_date' => 'nullable',
                'departure_date' => 'nullable',
                'checkbox' => 'nullable|in:on',
            ],[
                'mobile.*.regex' => 'The Person Registered phone number must be a valid 10-digit Indian number or a valid international number.',
                'pmobile.*.regex' => 'The People phone number must be a valid 10-digit Indian number or a valid international number.',
            ]);
        
            // Check if validation fails
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'errors' => $validator->errors()
                ]);
            }
        
            // Get validated data
            $validatedData = $validator->validated();
        
            // Upload the photo if present

            // $photoFileName = null;
            // if ($request->hasFile('photo')) {
            //     $photoFileName = AppHelp::uploadPhoto($request->file('photo'),'p');
            // }

            $photoFileName = null;
            if ($request->has('photo')) {
                $photoInput = $request->input('photo');

                if (str_starts_with($photoInput, 'data:image')) {
                    // Handle Base64 upload
                    $photoFileName = AppHelp::uploadBase64Photo($photoInput, 'p');
                } elseif ($request->hasFile('photo')) {
                    // Handle regular file upload
                    $photoFileName = AppHelp::uploadPhoto($request->file('photo'), 'p');
                }
            }


            // if other value types
            $members = $validatedData['member'] ?? null;
            $members = ($members == 'Other')? $request->other_value : $members;

            $arrival_date = $validatedData['arrival_date'] ?? null;
            $arrival_date = ($arrival_date != null)? date('Y-m-d H:i:s',strtotime($arrival_date)) : null;

            $deprature_date = $validatedData['departure_date'] ?? null;
            $deprature_date = ($deprature_date != null)? date('Y-m-d H:i:s',strtotime($deprature_date)) : null;

            // RegId
            $regId = AppHelp::generateRegId();

            $event_id = $request->event_id;
            $source = "SPOT";
        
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
            $accomodation->association = $validatedData['association'] ?? null;
            $accomodation->member = $members;
            $accomodation->agency_name = $validatedData['agency_name'] ?? null;
            $accomodation->visit_purpose = $validatedData['visit_purpose'] ?? null;
            $accomodation->duration = $validatedData['duration'] ?? null;
            $accomodation->accomodation = $validatedData['accomodation'] ?? null;
            $accomodation->total_people = $validatedData['total_people'] ?? null;
            $accomodation->arrival_date = $arrival_date;
            $accomodation->departure_date = $deprature_date;
            $accomodation->checkbox = isset($validatedData['checkbox']) ? true : false;
            $accomodation->reference = $request->reference;
            $accomodation->comments = $request->comments;

            
            // default
            $accomodation->segregate = 4; // General Bhavik
            $accomodation->status = 2; // yet to confirm
        
            // Save the accomodation
            $accomodation->save();
        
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
                        // 'total_people' => $validatedData['total_people'] ?? null,
                        'arrival_date' => $arrival_date,
                        'departure_date' => $deprature_date,
                        'checkbox' => isset($validatedData['checkbox']) ? true : false,
                        'reference' => $request->reference,
                        'comments' => $request->comments,
                        'created_at' => $time, // If you are using timestamps
                        'updated_at' => $time, // If you are using timestamps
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
