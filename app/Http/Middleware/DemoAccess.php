<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (config('stagio.demo')) {
            abort_unless(config('database.default') === 'demo', 503);
            if (!$request->isMethodSafe()) {
                abort_unless($request->routeIs('demo.start', 'logout'), 403);
            }
            if ($request->routeIs('login', 'register', 'password.*', 'verification.*')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
