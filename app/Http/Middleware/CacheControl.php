<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Class CacheControl
 *
 * Middleware that will add a non-caching header
 *
 * @package App\Http\Middleware
 * @author jthijssen@noxlogic.nl
 */
class CacheControl
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $response->header('Cache-Control', 'no-cache');
        return $response;
    }
}
