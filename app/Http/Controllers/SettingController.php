<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Setting;

class SettingController extends Controller
{
    
    public function __construct(){
        $this->middleware('permission:change-logo', ['only' => ['index','store',]]);
    }

    public function index(){

        $data['title'] = "Setting";
        $data['tags'] = "Setting";
        $data['logos'] = Setting::latest()->first();
        return view('setting.upload',$data);
        
    }

    public function store(Request $request){

        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);
    
        $imageName = time().'.'.$request->logo->extension();  
     
        $request->logo->move(public_path('logo'), $imageName);

        // Delete previus
        $old_logo = $request->old_logo;
        if(file_exists(public_path('logo/'.$old_logo)) && !empty($old_logo)){
            unlink(public_path('logo/'.$old_logo));
            Setting::where('logo','=',$old_logo)->delete();
        }
  
        // Add
        Setting::create([
            'logo' => $imageName,
        ]);
    
        return back()
            ->with('suc','You have successfully upload image.')
            ->with('image',$imageName); 

    }

}
