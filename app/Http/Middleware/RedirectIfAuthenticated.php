<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {

                $user = Auth::user();

                // Role ke hisaab se redirect
                if ($user->role === 'admin') {
                    return redirect('/admin/dashboard');
                } else {
                    return redirect('/user/dashboard');
                }
            }
        }

        return $next($request);
    }
}
