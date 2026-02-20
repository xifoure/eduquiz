<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $host = $request->getHost();
        $isAdminDomain = str_starts_with($host, 'admin.');

        if (!$isAdminDomain && Auth::user()->hasRole('admin')) {
            abort(403, 'Admin cannot access organization domain');
        }

        return $next($request);
    }
}
