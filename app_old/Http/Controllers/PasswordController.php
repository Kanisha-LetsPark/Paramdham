<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// DB
use Illuminate\Support\Facades\DB;

// Password Hash
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    
    public function index(Request $request){

        if($request->isMethod('get')){
            $data['title'] = "Password";
            $data['tags'] = "Change Password";
            return view('password.pwd_change',$data);
        }

        if($request->isMethod('post')){

            $this->validate($request,[
                'current_password' => 'required',
                'new_password' => 'required',
                'new_confirm_password' => 'same:new_password'
            ]);

            $data = DB::table('cms_users')->select('email','password')->where('email','=',session('LetLogAdmin.uEmail'))->first();

            if($data){

                if(Hash::check($request->current_password,$data->password)){

                   $update = DB::table('cms_users')
                            ->where('email','=',$data->email)
                            ->update([
                                'password' => Hash::make($request->new_password)
                            ]);

                    if($data){
                        return back()->with('suc','Password Changed Successfully');
                    } else {
                        return back()->with('warn','Oops something went wrong!');
                    }

                } else {

                    return back()->with('warn','Current password does not matched');
                    
                }

            }

            return back()->with('warn','Oops something went wrong!');

        }



    }

}
