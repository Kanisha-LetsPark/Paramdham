<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\AccomodationController;
use App\Http\Controllers\InputFieldSettingController;
use App\Http\Controllers\EventSettingController;
use App\Http\Controllers\LeadSettingController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SpotRegisterController;
use App\Http\Controllers\LogsActivityController;

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\AllocateRoomController;
use App\Http\Controllers\RoomBedMapController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\LogFormController;

use App\Http\Controllers\RegisterTypeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\TapsadhanaController;
use App\Http\Controllers\ZonecenterController;






/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



// Registration Form
use App\Http\Controllers\Registration\RegisterController;
Route::get('/',[RegisterController::class,'index'])->name('reg_form');
Route::post('/store',[RegisterController::class,'store'])->name('reg_store');


// session set
Route::post('session_setting',function(Request $request){

    if($request->ajax()){

        if($request->has('event_id')){
            session(['selected_event_id' => $request->event_id]);
        }
        else if($request->has('gender')){
            session(['selected_gender' => $request->gender]);
        }
        else if($request->has('leads')){
            session(['selected_leads' => $request->leads]);
        } else if($request->has('location')){
            session(['selected_location' => $request->location]);
        }
        
        return response()->json([
            'status' => 1
        ]);

    }

})->name('session_setting');

// session reset
Route::get('session_reset',function(Request $request){

    if($request->ajax()){

        session()->forget([
            'selected_event_id',
            'selected_gender',
            'selected_leads',
            'selected_location'
        ]);        
  
        return response()->json([
            'status' => 1
        ]);

    }

})->name('session_reset');



// Admin
Route::group(['prefix' => 'admin'], function(){

    Route::get('/',[LoginController::class,'index'])->name('/');
    Route::post('/login',[LoginController::class,'login'])->name('login');

    Route::group(['middleware' => ['CheckAuth','log_activity']],function(){


        // Logout
        Route::get('/logout',[LoginController::class,'logout'])->name('logout');
    
        // Dashboard
        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
        Route::get('/dashboard_detail', [DashboardController::class,'details'])->name('dash_detail');
    
        // Roles
        Route::resource('roles',RoleController::class)->except(['show','destroy']);
        Route::get('/roles/{id}',[RoleController::class,'destroy'])->name('roles.delete');
    
        // Permission
        Route::resource('permissions',PermissionController::class)->except(['show','destroy']);
        Route::get('/permissions/{id}',[PermissionController::class,'destroy'])->name('permissions.delete');
    
        // User
        Route::resource('users',UserController::class)->except(['show','destroy']);
        Route::get('/users/{id}',[UserController::class,'destroy'])->name('users.delete');
        Route::post('/userStatus',[UserController::class,'status'])->name('users.status');
        

        // user activity
        Route::get('user_logs',[LogsActivityController::class,'index'])->name('logs.index');

        // Change Password
        Route::match(['get','post'],'/password_change',[PasswordController::class,'index'])->name('pwd.index');
    
        // Settings
        Route::resource('setting',SettingController::class);

        // Field Setting
        Route::resource('fields',InputFieldSettingController::class)->except(['show','destroy']);
        Route::get('/fields/{id}',[InputFieldSettingController::class,'destroy'])->name('fields.delete');

        // Lead Setting
        Route::resource('leads',LeadSettingController::class)->except(['show','destroy']);
        Route::get('/leads/{id}',[LeadSettingController::class,'destroy'])->name('leads.delete');

        // locations Setting
        Route::resource('locations',LocationController::class)->except(['show','destroy']);
        Route::get('/locations/{id}',[LocationController::class,'destroy'])->name('locations.delete');

        // Events
        Route::resource('events',EventSettingController::class)->except(['show','destroy']);
        Route::get('/events/{id}',[EventSettingController::class,'destroy'])->name('events.delete');
        Route::post('/eventStatus',[EventSettingController::class,'status'])->name('events.status');

        // accomodation
        Route::get('accomodations_report',[AccomodationController::class,'index'])->name('acc_report');
        Route::get('accomodations_data',[AccomodationController::class,'moreData'])->name('acc_data');
        Route::post('accomodations_comment',[AccomodationController::class,'comments'])->name('acc_comments');
        Route::post('accomodations_status',[AccomodationController::class,'statusUpdate'])->name('acc_status_update');
        Route::post('accomodations_segregate',[AccomodationController::class,'segregateUpdate'])->name('acc_segregate_update');
        Route::get('accomodations_report_export',[AccomodationController::class,'exportAccomodations'])->name('acc_export');


        // spot regsiter
        Route::get('spot_register',[SpotRegisterController::class,'events'])->name('spot_reg_event');
        Route::get('spot_reg/{event?}',[SpotRegisterController::class,'index'])->name('spot_reg_form');
        Route::post('spot_reg/store',[SpotRegisterController::class,'store'])->name('spot_reg_store');

        // create builing
        Route::get('building_main', [BuildingController::class,'events'])->name('building_main');
        Route::get('buildings', [BuildingController::class, 'index'])->name('buildings');
        Route::post('build_add', [BuildingController::class,'store'])->name('build_add');
        Route::put('build_update', [BuildingController::class,'update'])->name('build_update');
        Route::post('build_status', [BuildingController::class,'status'])->name('build_status');
        Route::get('build_delete', [BuildingController::class,'destroy'])->name('build_delete');
        
        // Rooms
        Route::get('rooms', [RoomController::class,'index'])->name('rooms.index');
        Route::post('room_add',[RoomController::class,'store'])->name('rooms.store');
        Route::post('room_update',[RoomController::class,'update'])->name('rooms.update');
        Route::get('room_delete', [RoomController::class,'destroy'])->name('rooms.delete');

        // create beds
        Route::get('beds', [BedController::class,'index'])->name('beds.index');
        Route::post('bed_add', [BedController::class,'store'])->name('beds.store');
        Route::put('bed_update', [BedController::class,'update'])->name('beds.update');
        Route::get('bed_delete', [BedController::class,'destroy'])->name('beds.delete');

        // allocate room
        Route::get('/room_fetch',[AllocateRoomController::class,'rooms']);
        Route::post('/check_acc_status',[AllocateRoomController::class,'accCheckStatus']);
        Route::get('/check_status',[AllocateRoomController::class,'checkStatus'])->name('check_status');
        Route::post('/allocate_beds',[AllocateRoomController::class,'allocate']);

        // View Room/Beds structure
        Route::get('/room_beds_map',[RoomBedMapController::class,'index'])->name('room_bed.index');

        // checkin controller
        Route::get('/checkin',[CheckinController::class,'index'])->name('checkin.index');
        Route::post('/checkin_',[CheckinController::class,'checkIn'])->name('checkin.update');
        Route::post('/checkin_extension',[CheckinController::class,'extension'])->name('checkin.extension');
        Route::get('/checkin_checkout_report_export',[CheckinController::class,'exports'])->name('check_in_out_export');


        // Approval
        Route::get('/approval',[ApprovalController::class,'index'])->name('approval.index');
        Route::post('/approval_',[ApprovalController::class,'approved'])->name('approval.update');

        // Logs 
        Route::get('/log_form',[LogFormController::class,'index'])->name('log_form');
        Route::get('/form_detail',[LogFormController::class,'formDetail'])->name('form_detail');

        // Register Types setting
        Route::resource('registertypes',RegisterTypeController::class)->except(['show','destroy']);
        Route::get('/registertypes/{id}',[RegisterTypeController::class,'destroy'])->name('registertypes.delete');

        // Designation setting
        Route::resource('designations',DesignationController::class)->except(['show','destroy']);
        Route::get('/designations/{id}',[DesignationController::class,'destroy'])->name('designations.delete');

        // Tap sadhana setting
        Route::resource('tapsadhans',TapsadhanaController::class)->except(['show','destroy']);
        Route::get('/tapsadhans/{id}',[TapsadhanaController::class,'destroy'])->name('tapsadhans.delete');

        // Zone and center setting
        Route::resource('zonecenters',ZonecenterController::class)->except(['show','destroy']);
        Route::get('/zonecenters/{id}',[ZonecenterController::class,'destroy'])->name('zonecenters.delete');
    
    
    });

});





