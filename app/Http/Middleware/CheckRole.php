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
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  mixed ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['error' => 'No user'], 403);
        }
        if (!$user->role) {
            return response()->json(['error' => 'No role', 'user' => $user], 403);
        }
        if (!in_array($user->role->name, $roles)) {
            return response()->json([
                'error' => 'Unauthorized',
                'user_role' => $user->role->name,
                'allowed_roles' => $roles
            ], 403);
        }
        return $next($request);
    }
} 