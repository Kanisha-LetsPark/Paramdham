<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class WhatsappWebhookController extends Controller
{

    private $secret = "1daf357e-41f5-4c09-9fda-042e3efa7171";

    protected $date_time = null;
    public function __construct(){
        $this->date_time = date('Y-m-d H:i:s');
    }

    public function index(Request $request){

        // Get raw payload
        $payload = $request->getContent();

        // Get signature from headers
        $signature = $request->header('Interakt-Signature');

        // Validate signature
        if (!$signature || !$this->isValidSignature($this->secret, $payload, $signature)) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid Signature',
            ], 403);
        }

        // Store raw payload
        $inserted = DB::table('test_webhook')->insert([
            'created_at' => now(),
            'raw_data' => $payload,
        ]);

        if ($inserted) {
            return response()->json([
                'status' => 1,
                'message' => 'Success',
                'data' => json_decode($payload, true)
            ], 200);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Failed to store data'
        ], 500);
    }

    // Generate Interakt compatible hash
    private function computeHash($secret, $payload){
        $prefix = "sha256=";
        $hexHash = hash_hmac('sha256', $payload, $secret);
        return $prefix . $hexHash;
    }

    // Compare computed hash with signature
    private function isValidSignature($secret, $payload, $verify){
        $computed = $this->computeHash($secret, $payload);
        return hash_equals($verify, $computed);
    }

}

?>