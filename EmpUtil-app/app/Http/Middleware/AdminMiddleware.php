<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        Log::info('Admin middleware triggered.');
        
        $user = auth()->user();
        
        if ($user) {
            $roles = $user->getRoleNames(); // Get roles directly using Spatie method
            Log::info('User Roles:', ['roles' => $roles]);

            if (!$roles->contains('admin')) {
                Log::warning('User does not have admin role:', ['user_id' => $user->id]);
                abort(403, 'Unauthorized');
            }
        } else {
            Log::warning('Unauthorized access attempt - no user logged in.');
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }

}
