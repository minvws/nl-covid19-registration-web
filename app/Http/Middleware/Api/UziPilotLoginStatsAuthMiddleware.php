<?php

declare(strict_types=1);

namespace App\Http\Middleware\Api;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class UziPilotLoginStatsAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): (Response|RedirectResponse) $next
     * @return Response|JsonResponse|RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response|JsonResponse|RedirectResponse
    {
        if (config('login-stats.uzipilot_auth.enabled') === false) {
            return $next($request);
        }

        $user = $request->getUser();
        $password = $request->getPassword();

        if ($password === null || $user === null) {
            // If there is nu user of password, return a 401 response.
            $this->throwUnauthorizedHttpException();
        }

        if (!$this->authUserAndPasswordAreValid($user ?? '', $password ?? '')) {
            // If the user or password does not match, return a 401 response.
            $this->throwUnauthorizedHttpException();
        }

        return $next($request);
    }

    protected function throwUnauthorizedHttpException(): void
    {
        throw new UnauthorizedHttpException('Basic', 'Invalid credentials.');
    }

    protected function authUserAndPasswordAreValid(string $user, string $password): bool
    {
        return $user === config('login-stats.uzipilot_auth.user')
            && Hash::check($password, config('login-stats.uzipilot_auth.password'));
    }
}
