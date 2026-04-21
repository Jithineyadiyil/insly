<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckTechnicalManagementRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
       $user = Auth::user();

        if (!$user || (!in_array('ROLE_TECHNICAL', $user->roles) && !in_array('"ROLE_TECHNICAL_MANAGER', $user->roles) &&  !in_array('"ROLE_TECHNICAL_LEAD', $user->roles) )) {
            abort(404, 'No permission');
            
        }

        return $next($request);
    }
}
