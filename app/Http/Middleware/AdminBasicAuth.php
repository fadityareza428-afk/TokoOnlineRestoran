<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminBasicAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $username = env('ADMIN_USER');
        $password = env('ADMIN_PASS');

        // If no admin credentials set, deny access
        if (! $username || ! $password) {
            return response('Admin access not configured.', 403);
        }

        $hasAuth = $request->getUser() !== null || $request->header('Authorization');

        $user = $request->getUser();
        $pass = $request->getPassword();

        if ($user === $username && $pass === $password) {
            return $next($request);
        }

        $headers = ['WWW-Authenticate' => 'Basic realm="Admin"'];
        return response('Unauthorized.', 401, $headers);
    }
}
