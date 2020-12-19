<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function toResponse($request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->is_admin) {
            return Redirect::route(config('routes.users').'.create');
        }
        return Redirect::route(config('routes.vaccinations').'.create');
    }

}
