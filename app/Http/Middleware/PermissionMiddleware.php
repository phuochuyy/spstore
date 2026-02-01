<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     * 
     * Usage: middleware('permission:manage_products') or middleware('permission:manage_products,manage_categories')
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$permissions
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Please sign in to access this page.');
        }

        $user = auth()->user();

        if (!$user->hasAnyPermission($permissions)) {
            abort(403, 'Access denied. You do not have the required permissions.');
        }

        return $next($request);
    }
}
