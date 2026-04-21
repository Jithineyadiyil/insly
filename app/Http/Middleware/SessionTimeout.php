<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SessionTimeout {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        if (session('last_activity')) {

            $lifetime = config('session.lifetime'); // dynamic
            $inactive = Carbon::parse(session('last_activity'))->addMinutes($lifetime);

            if (Carbon::now()->gt($inactive)) {

                Auth::logout();
                session()->flush();

                return redirect()->route('login')->with('error', 'Session expired');
            }
        }

        // update last activity time
        session(['last_activity' => Carbon::now()]);

        return $next($request);
    }
}
