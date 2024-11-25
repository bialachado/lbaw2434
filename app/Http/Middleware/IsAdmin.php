<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AdminUser; 

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Assuming your User model has a 'role' field and admin role is 'admin'
        
        if (auth()->check() && AdminUser::where('user_id', auth()->id())->exists()) {
            return $next($request); // Allow the request to proceed
        }

        // If the user is not an admin, deny access with 403
        return abort(403, 'Access denied');
    }
}
