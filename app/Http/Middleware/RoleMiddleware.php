<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user has the required role
        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Access denied. Admin role required.');
        }

        if ($role === 'staff' && !$user->isStaff()) {
            abort(403, 'Access denied. Staff role required.');
        }

        if ($role === 'admin_or_staff' && !$user->isAdminOrStaff()) {
            abort(403, 'Access denied. Admin or Staff role required.');
        }

        return $next($request);
    }
}
