<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  array<int, string>  $roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        if (empty($roles)) {
            return $next($request);
        }

        $allowedRoles = array_map('strval', $roles);

        if (! in_array((string) $user->role_id, $allowedRoles, true)) {
            abort(403, 'Access denied for your role.');
        }

        return $next($request);
    }
}
