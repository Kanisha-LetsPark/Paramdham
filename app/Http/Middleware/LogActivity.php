<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogActivity
{


    protected $deleteRoutes = [
        'roles.delete',
        'permissions.delete',
        'users.delete',
        'fields.delete',
        'leads.delete',
        'events.delete',
        'build_delete',
        'rooms.delete',
        'beds.delete'
    ];

    // Define routes to exclude from logging (with method-based filtering)
    protected $excludedRoutes = [
        'POST' => [
            'spot_reg_store',
        ],
        'GET' => [
            // Add GET routes to exclude if needed
        ],
        // Add other methods like 'PUT', 'DELETE' if needed
    ];



    public function handle($request, Closure $next){
        // Allow access to the next request
        $response = $next($request);

        // Log activities if the user is authenticated
        if (Auth::check()) {
            $userId = Auth::id();
            $username = Auth::user()->name;
            $currentTimestamp = now();
            $activity = '';
            $type = '';
            $path = $request->path(); // Get the request path
            $data = json_encode($request->except('_token')); // Capture the request data

            $method = $request->method();
            $routeName = $request->route()->getName();

            // ✅ Skip logging if this route is in the excluded list for the current method
            if (isset($this->excludedRoutes[$method]) && in_array($routeName, $this->excludedRoutes[$method])) {
                return $response;
            }


            // Capture the CRUD operations based on the HTTP method
            switch ($method) {
                case 'POST':
                    $type = 'Created';
                    $activity = 'Data: ' . $data;
                    break;
                case 'GET':
                    $type = 'Accessed';
                    break;
                case 'PUT':
                case 'PATCH':
                    $type = 'Updated';
                    $activity = 'Data: ' . $data;
                    break;
                case 'DELETE':
                    $type = 'Deleted';
                    break;
            }

            // Route replace if for deleted
            $routeName = $request->route()->getName(); // Get the current route name
            if (in_array($routeName, $this->deleteRoutes)) {
                $type = 'Deleted';
            }

            // Log the activity if a relevant action was performed
            if ($type) {
                // Check for recent logs to prevent logging the same action multiple times in a minute
                $recentLog = DB::table('logs_activity')
                    ->where('user_id','=',$userId)
                    ->where('path','=',$path)
                    ->where('type','=',$type)
                    ->where('created_at', '>=', now()->subMinute())
                    ->first();

                // Log the activity if it doesn't exist in the last minute
                if (!$recentLog) {
                    DB::table('logs_activity')->insert([
                        'user_id'    => $userId,
                        'username'   => $username,
                        'path'       => $path,
                        'type'       => $type,
                        'activity'   => $activity,
                        'created_at' => $currentTimestamp,
                    ]);
                }
            }
        }

        return $response;
    }
}
