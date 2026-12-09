<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTigoSource
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check every URL independently; visiting once must not unlock the session.
        abort_unless($request->query('tsource') === config('tigo.tsource'), 404, '', [
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex, follow',
        ]);

        return $next($request);
    }
}
