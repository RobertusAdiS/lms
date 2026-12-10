<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTeacher
{
    /**
     * Restrict the request to users with the teacher role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isTeacher(), 403);

        return $next($request);
    }
}
