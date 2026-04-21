<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckSalesManagementRole {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        $user = Auth::user();

        if (!$user || (!in_array('ROLE_MANAGEMENT_ADMIN', $user->roles) && !in_array('ROLE_SALES_MANAGER', $user->roles))) {
            abort(404, 'No permission');
        }

        return $next($request);
    }
}
