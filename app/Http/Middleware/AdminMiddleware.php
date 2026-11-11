<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Allow only authenticated admin users into the administration area.
     *
     * The project stores the admin flag in `users.user_type` (1 => admin).
     * The role check is kept as a fallback for installations that already
     * use the role/permission tables.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('auth.customer.login-register-form'));
        }

        if ((int) $user->user_type !== 1 && ! $user->hasRole('admin')) {
            abort(403);
        }

        return $next($request);
    }
}
