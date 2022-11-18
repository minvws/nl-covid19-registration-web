<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

/**
 * Class LoginResponse
 *
 * Response after logging in that will show the correct page based on the current status of the user
 *
 * @package App\Http\Responses
 */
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
        if ($user->password_updated_at === null) {
            return Redirect::route('profile.show');
        }
        if ($user->is_admin) {
            return Redirect::route('users.create');
        }
        if (config('app.mode') === 'ZKVI') {
            return Redirect::route('vaccinations.dossier.create');
        }
        return Redirect::route('vaccinations.create');
    }
}
