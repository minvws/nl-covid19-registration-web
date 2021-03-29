<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\UziService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use MinVWS\PUZI\Exceptions\UziException;

/**
 * Class Requires2FA
 *
 * Middleware that checks if the user has / needs 2FA
 *
 * @package App\Http\Middleware
 * @author annejan@noprotocol.nl
 */
class Requires2FA
{

    /** @var UziService */
    protected $uziService;

    /**
     * UziController constructor.
     *
     * @param UziService $uziService
     */
    public function __construct(UziService $uziService)
    {
        $this->uziService = $uziService;
    }

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->two_factor_secret !== null && !$user->isUziUser()) {
                return $next($request);
            }
            if ($user->isUziUser()) {
                try {
                    $uziUser = $this->uziService->getUserFromUzi($request);
                    if ($user->id === $uziUser->id) {
                        return $next($request);
                    }
                } catch (UziException $exception) {
                    Log::alert($exception->getMessage(), [
                        'user_id' => $user->id,
                        'ip_address' => request()->ip()
                    ]);
                    abort(403, __($exception->getMessage()));
                }
            }
            abort(403, __('No 2FA options available for user'));
        }

        $user = Auth::user();
        Log::alert('User without 2FA attempting usage', [
            'user_id' => $user === null ? null : $user->id,
            'ip_address' => request()->ip()
        ]);
        abort(401, 'Access denied');
    }
}
