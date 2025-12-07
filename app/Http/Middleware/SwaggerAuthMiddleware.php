<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SwaggerAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {


        $allowedIPs = ['127.0.0.1', 'your.own.ip.here']; // Add your IP(s)

        if (!in_array($request->ip(), $allowedIPs)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
