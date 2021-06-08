<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use MinVWS\PUZI\Exceptions\UziException;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Auth\AuthenticationException;
use MinVWS\PUZI\Laravel\AuthenticatableUziUser;
use MinVWS\PUZI\UziReader;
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
     * @var UziReader
     */
    protected $uziReader;
    /**
     * @var UziValidator
     */
    protected $uziValidator;

    /**
     * Create a new middleware instance.
     *
     * @param Auth $auth
     * @param UziReader $reader
     * @param UziValidator $validator
     */
    public function __construct(Auth $auth, UziReader $reader, UziValidator $validator)
    {
        $this->auth = $auth;
        $this->uziReader = $reader;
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
            $uziUser = $this->uziReader->getDataFromRequest($request);
            if (!$this->uziValidator->isValid($uziUser)) {
                throw new AuthenticationException('Unauthenticated.');
            }

            return $next($request);
        } catch (UziException $e) {
            // Exception
        }

        throw new AuthenticationException('Unauthenticated.');
    }
}
