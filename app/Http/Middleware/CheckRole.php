<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles ): Response
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized. Silakan login dulu, bro.'], 401);
        }

        if (!is_array($roles)) {
        $roles = [$roles];
    }

        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'message' => 'Forbidden. Role Anda (' . $request->user()->role . ') tidak punya akses ke sini!'
            ], 403);
        }

        return $next($request);
    }
}
