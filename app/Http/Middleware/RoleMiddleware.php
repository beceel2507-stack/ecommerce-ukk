<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            abort(403, "Unauthorized. Please login.");
        }

        $user = auth()->user();

        // Allow Admin to access everything (Super Admin)
        if ($user->role === 'admin') {
            return $next($request);
        }

        if (!in_array($user->role, $roles)) {
            abort(403, "Unauthorized. Your role: {$user->role}. Required roles: " . implode(', ', $roles));
        }

        return $next($request);
    }
}
