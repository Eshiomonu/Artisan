<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PageTimeoutMiddleware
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
        if (now()->diffInMinutes(session('lastActivityTime')) == config('session.lifetime')) {
            if (auth()->check() && auth()->id() > 1) {
                $user = auth()->user();
                auth()->logout();

                $user->update(['is_logged_in' => false]);
                $this->reCacheAllUsersData();

                session()->forget('lastActivityTime');

                return redirect(route('login'));
            }

        }
    }
}
