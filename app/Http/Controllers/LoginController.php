<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Session;

class LoginController extends Controller
{


    // Logs
    public function logs($request,$userId){
        DB::table('logs_data')->insert([
            'userId' => $userId,
            'userdata' => $request->email,
            'ipAddress' => $request->ip(),
            'userAgent' => $request->userAgent(), 
            'platform' => php_uname('s').' '.php_uname('v'),
            'login_time' => date('Y-m-d H:i:s'),
            'source' => 'Panel',
        ]);
    }
    

    // Login
    public function index(Request $request){
        
        return view('login');

    }

    public function login(Request $request){

        $this->validate($request,[
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $data = DB::table('cms_users')
                ->where('email','=',$request->email)
                // ->where('username','=',$request->email)
                ->select('id','name','email','password','status','location','id_cms_privileges','default_location')
                ->first();

        if(!is_null($data)){

            if($data->status == 0){
                return back()->with('warn','Your account is deactivated, please contact your administrator.');
            }

            if(Hash::check($request->password,$data->password)){

                // Store Login info
                $this->logs($request,$data->id);
                
                $sess = [
                    "uId" => $data->id,
                    "uRole" => $data->id_cms_privileges,
                    "uName" => $data->name,
                    "uEmail" => $data->email,
                    "uLocation" => json_decode($data->location,true),
                    "isLog" => TRUE,
                ];

                // Auth 
                $credentials = $request->only('email', 'password');
                Auth::attempt($credentials);

                // default location set session
                if(!empty($data->default_location)){
                    session(['selected_location' => $data->default_location]);
                }

                // set session
                $request->session()->put('LetLogAdmin',$sess);

                return redirect()->route('dashboard');

            }

            return back()->with('warn','Invalid credential!');

        }

        return back()->with('warn','Invalid credential!');
      
    }

    public function logout(){
        if(session()->has('LetLogAdmin')){

            // session()->pull('LetLogAdmin');
            // session()->pull('selected_event_id');
            // session()->pull('selected_gender');
            // session()->pull('selected_leads');
            // session()->pull('selected_location');

            $sessionKeys = [
                'LetLogAdmin',
                'selected_event_id',
                'selected_gender',
                'selected_leads',
                'selected_location'
            ];
    
            // Loop through the keys and remove each from the session
            foreach ($sessionKeys as $key) {
                session()->forget($key);
            }

            return redirect()->route('/');
        }
        return back();
    }


}
