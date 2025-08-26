<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class EmployeeMiddleware
{
    public function handle($request, Closure $next)
    {
        Log::info('Employee middleware triggered.');
        
        $user = auth()->user();
        
        if ($user) {
            $roles = $user->getRoleNames(); // Get roles directly using Spatie method
            Log::info('User Roles:', ['roles' => $roles]);

            if (!$roles->contains('employee')) {
                Log::warning('User does not have employee role:', ['user_id' => $user->id]);
                abort(403, 'Unauthorized');
            }
        } else {
            Log::warning('Unauthorized access attempt - no user logged in.');
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
