<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class RoutePermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $routeName = Route::currentRouteName();

        if ($user && $user->hasPermissionTo($routeName)) {
            return $next($request);
        }

        return redirect()->route('dashboard')->with('error', 'غير مسموح لك بالدخول إلى هذه الصفحة');
    }
}
