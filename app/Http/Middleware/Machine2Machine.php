<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use MinVWS\PUZI\Exceptions\UziException;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Auth\AuthenticationException;
use MinVWS\PUZI\UziValidator;

/**
 * Class Machine2Machine
 *
 * Middleware that checks if the incoming request has a valid Uzi certificate
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
 */
class Machine2Machine
{
    /**
     * @var Auth
     */
    protected $auth;

    /**
     * @var UziValidator
     */
    protected $uziValidator;

    /**
     * Create a new middleware instance.
     *
     * @param Auth $auth
     * @param UziValidator $validator
     */
    public function __construct(Auth $auth, UziValidator $validator)
    {
        $this->auth = $auth;
        $this->uziValidator = $validator;
    }

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @param null|string $guard
     * @return mixed
     * @throws AuthenticationException
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (! $request->secure() && !App::environment(['local', 'testing'])) {
            abort(400, 'The UZI auth requires a HTTPS connection.');
        }

        try {
            if (!$this->uziValidator->isValid($request)) {
                throw new AuthenticationException('Unauthenticated.');
            }

            return $next($request);
        } catch (UziException $e) {
            // Exception
        }

        throw new AuthenticationException('Unauthenticated.');
    }
}
