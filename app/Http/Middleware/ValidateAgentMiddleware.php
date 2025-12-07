<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateAgentMiddleware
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
        // Check if the user is an admin (for example)
        if (auth()->user()->role !== "Agent")
            return redirect()->route('login.log')->with("error", "Unauthorized Access");

        if (auth()->user()->block === 1)
            return redirect()->route('login.log')->with("error", "Your account has been restricted. Contact us on info@artisanoga.com");

        if (auth()->user() && auth()->user()->status == 0)
            return redirect()->route('login.log')->with("error", "You account has not been activated.");


        return $next($request);
    }
}
