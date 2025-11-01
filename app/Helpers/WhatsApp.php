<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class WhatsApp
{
    // Static configuration variables
    private static string $apiKey;
    private static string $baseUrl;
    private static string $countryCode;

    // Initialize static config values
    private static function init(): void{
        self::$apiKey = env('INTERAKT_API_KEY');
        self::$baseUrl = env('INTERAKT_BASE_URL');
        self::$countryCode = env('WHATSAPP_COUNTRY_CODE');
    }

    // Permissions
    public static function permission($template_name){
        $sql = DB::table('whatsapp_perm')
        ->where('template_name','=',$template_name)
        ->select('status')
        ->first();
        if($sql !== null && $sql->status == 1){
            return true;
        }
        return false;
    }

    // Get users data
    public static function guestData($id){

        $data = DB::table('accomodations as a')
        ->leftJoin('event_settings as e','a.event_id','=','e.event_id')
        ->leftJoin('buildings as b','a.building_id','=','b.id')
        ->leftJoin('locations as l','b.location','=','l.id')
        ->leftJoin('rooms as r','a.room_id','=','r.id')
        ->leftJoin('beds as bed','a.bed_id','=','bed.id')
        ->select([
            DB::raw('IFNULL(e.event_name, "") as event_name'),
            DB::raw('IFNULL(a.id, "") as acc_id'),
            DB::raw('IFNULL(a.reg_id, "") as reg_id'),
            DB::raw('IFNULL(a.fname, "") as fname'),
            DB::raw('IFNULL(a.lname, "") as lname'),
            DB::raw('IFNULL(a.gender, "") as gender'),
            DB::raw('IFNULL(a.age, "") as age'),
            DB::raw('IFNULL(a.city, "") as city'),
            DB::raw('IFNULL(a.mobile, "") as mobile'),
            DB::raw('IFNULL(b.name, "") as build_name'),
            DB::raw('IFNULL(r.name, "") as room_name'),
            DB::raw('IFNULL(bed.name, "") as bed_name'),
            DB::raw('IFNULL(l.name, "") as location'),
            DB::raw('IFNULL(a.status, "") as status'),
            DB::raw('IFNULL(DATE(a.arrival_date), "") as arrival_date'),
            DB::raw('IFNULL(DATE_FORMAT(a.arrival_date, "%h:%i %p"), "") as arrival_time'),
            DB::raw('IFNULL(DATE(a.departure_date), "") as departure_date'),
            DB::raw('IFNULL(DATE_FORMAT(a.departure_date, "%h:%i %p"), "") as departure_time'),
        ]);

        $data = $data->whereIn('a.id',$id);
        $data = $data->get();

        if($data->isNotEmpty()){
            return $data;
        }

        return false;

    }

    public static function sendTemplateMessage(string $phoneNumber, string $templateName, array $templateData){
        try {

            self::init();

            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . self::$apiKey,
                'Content-Type' => 'application/json'
            ])->post(self::$baseUrl . '/public/message/', [
                'countryCode' => self::$countryCode,
                'phoneNumber' => self::cleanPhoneNumber($phoneNumber),
                'type' => 'Template',
                'template' => [
                    'name' => $templateName,
                    'languageCode' => 'en',
                    'bodyValues' => array_values($templateData)
                ]
            ]);

            if ($response->successful()) {
                // Log::info('WhatsApp message sent', [
                //     'phone' => $phoneNumber,
                //     'template' => $templateName,
                //     'response' => $response->json()
                // ]);
                return $response->json();
            }

            throw new Exception('API request failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('WhatsApp send error: ' . $e->getMessage());
            throw $e;
        }
    }

    public static function trackUser(string $phoneNumber, array $userDetails){
        try {
            self::init();

            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . self::$apiKey,
                'Content-Type' => 'application/json'
            ])->post(self::$baseUrl . '/public/track/users/', [
                'phoneNumber' => self::cleanPhoneNumber($phoneNumber),
                'countryCode' => self::$countryCode,
                'traits' => $userDetails
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new Exception('User tracking failed: ' . $response->body());
        } catch (Exception $e) {
            Log::error('User track error: ' . $e->getMessage());
            throw $e;
        }
    }

    public static function cleanPhoneNumber(string $phoneNumber): string{
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

        // if (strlen($cleaned) === 10 && !str_starts_with($cleaned, '91')) {
        //     $cleaned = '91' . $cleaned;
        // }

        return $cleaned;
    }

    // send one form submit
    public static function formSubmit($phone,$regId,$event_name,$location){

        if (empty($phone) || empty($regId)) {
            return false;
        }

        // $templateName = 'form_submitted_approval_pending';
        $templateName = 'form_submitted_approval_pending_generic';
        $times = date("Y-m-d h:i:s");

        // check permission to send
        if(self::permission($templateName) == false){
            return false;
        }
        // End

        // Prepare template data
        // $templateData = [
        //     'booking_number' => $regId,
        //     'guidelines_link' => 'https://www.parasdham.org/guidelines'
        // ];
        $templateData = [
            'event_name' => $event_name,
            'location' => $location,
            'booking_number' => $regId,
            'guidelines_link' => 'https://www.parasdham.org/guidelines'
        ];

        try {
            $res = self::sendTemplateMessage($phone, $templateName, $templateData);
        } catch (\Exception $e) {
            Log::error('Form submit message failed', [
                'reg_id' => $regId,
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return false;
        }

        $resArray = json_decode(json_encode($res), true);
        $sentId = $resArray['id'] ?? null;

        $data[] = [
            'acc_id'         => "",
            'booking_id'     => $regId,
            'customer_phone' => $phone,
            'template_name'  => $templateName,
            'response_data'  => json_encode($res),
            'status_id'      => $sentId, 
            'created_at'     => $times,
        ];

        DB::table('whatsapp_logs')->insert($data);

        return true;
    }

    // room allocated
    public static function roomAllocated($regId){

        // Template name
        $templateName = 'room_allocated';
        $times = date("Y-m-d h:i:s");

        // check permission to send
        if(self::permission($templateName) == false){
            return false;
        }
        // End

        $guest = self::guestData($regId);

        if(!empty($guest)) {

            $data = [];

            foreach ($guest as $val) {

                if (!isset($val->mobile, $val->reg_id, $val->room_name, $val->build_name, $val->arrival_date, $val->departure_date)) {
                    continue;
                }

                $templateData = [
                    'booking_number'   => $val->reg_id,
                    'room_number'      => $val->room_name,
                    'location'         => $val->build_name,
                    'arrival_date'     => $val->arrival_date." ".$val->arrival_time,
                    'departure_date'   => $val->departure_date." ".$val->departure_time,
                    'guidelines_link'  => 'https://www.parasdham.org/guidelines',
                ];

                try {
                    $res = self::sendTemplateMessage($val->mobile, $templateName, $templateData);
                } catch (\Exception $e) {
                    // You could log the error here
                    Log::error('Room allocation message failed', [
                        'reg_id' => $val->reg_id ?? null,
                        'mobile' => $val->mobile ?? null,
                        'error' => $e->getMessage()
                    ]);
                    continue;
                }

                $resArray = json_decode(json_encode($res), true);
                $sentId = $resArray['id'] ?? null;


                $data[] = [
                    'acc_id'         => $val->acc_id,
                    'booking_id'     => $val->reg_id,
                    'customer_phone' => $val->mobile,
                    'template_name'  => $templateName,
                    'response_data'  => json_encode($res),
                    'status_id'      => $sentId,
                    'created_at'     => $times,
                ];
            }

            // Insert data
            if (!empty($data)) {
                DB::table('whatsapp_logs')->insert($data);
            }
        }

        return true;

    }

    // Stay approved
    public static function stayApproved($regId){

        // Template name
        $templateName = 'stay_approved';
        $times = date("Y-m-d h:i:s");

        // check permission to send
        if(self::permission($templateName) == false){
            return false;
        }
        // End

        $guest = self::guestData($regId);

        if(!empty($guest)) {

            $data = [];

            foreach ($guest as $val) {

                if (!isset($val->mobile, $val->reg_id, $val->room_name, $val->build_name, $val->arrival_date, $val->departure_date)) {
                    continue;
                }

                $templateData = [
                    'booking_number'   => $val->reg_id,
                    'arrival_date'     => $val->arrival_date." ".$val->arrival_time,
                    'departure_date'   => $val->departure_date." ".$val->departure_time,
                    'guidelines_link'  => 'https://www.parasdham.org/guidelines',
                ];

                try {
                    $res = self::sendTemplateMessage($val->mobile, $templateName, $templateData);
                } catch (\Exception $e) {
                    // You could log the error here
                    Log::error('Stay Approval message failed', [
                        'reg_id' => $val->reg_id ?? null,
                        'mobile' => $val->mobile ?? null,
                        'error' => $e->getMessage()
                    ]);
                    continue;
                }

                $resArray = json_decode(json_encode($res), true);
                $sentId = $resArray['id'] ?? null;


                $data[] = [
                    'acc_id'         => $val->acc_id,
                    'booking_id'     => $val->reg_id,
                    'customer_phone' => $val->mobile,
                    'template_name'  => $templateName,
                    'response_data'  => json_encode($res),
                    'status_id'      => $sentId,
                    'created_at'     => $times,
                ];
            }

            // Insert data
            if (!empty($data)) {
                DB::table('whatsapp_logs')->insert($data);
            }
        }

        return true;

    }


}
