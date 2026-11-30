<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }
        $userRole = $user->role ?? null;

        if (!$userRole || ! in_array($userRole, $roles, true)) {
            return response()->json([
                'message' => 'Forbidden. Insufficient role.',
            ], 403);
        }

        return $next($request);
    }
}
