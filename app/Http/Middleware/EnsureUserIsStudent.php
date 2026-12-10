<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    /**
     * Restrict the request to users with the student role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isStudent(), 403);

        return $next($request);
    }
}
