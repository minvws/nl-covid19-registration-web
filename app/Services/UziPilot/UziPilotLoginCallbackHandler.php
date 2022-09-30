<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Models\LoginActivity;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UziPilotLoginCallbackHandler implements UziPilotLoginCallbackHandlerInterface
{
    /**
     * @throws Exception
     */
    public function handleUziLogin(UziPilotResponse $uziPilotResponse): RedirectResponse
    {
        if (empty($uziPilotResponse->uziNumber)) {
            throw new UziPilotNoUziNumberException();
        }

        if (
            !$uziPilotResponse->hasAnyRole(config('uzi.allowed_roles'))
            && !$this->uziNumberOnWhitelist($uziPilotResponse->uziNumber)
        ) {
            throw new UziPilotAuthException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
        }

        $user = User::firstOrCreate(
            ['email' => $uziPilotResponse->email],
            $this->getUserFields($uziPilotResponse, $this->getUziWhitelistFields($uziPilotResponse->uziNumber))
        );

        // Always check if the uzi role is an admin role. It will probably never change (otherwise uzi number will
        // change too and this becomes a complete new user), but just in case of exceptions, we do an extra check
        $user->is_admin = $uziPilotResponse->hasAnyRole(config('uzi.admin_roles'));
        $user->save();


        /** @var User $user */
        Auth::login($user);

        LoginActivity::createForUser($user, LoginActivity::FROM_UZIPILOT_DIGID);

        return new RedirectResponse(RouteServiceProvider::HOME);
    }

    /**
     * @throws Exception
     */
    private function getUserFields(UziPilotResponse $uziPilotResponse, array $override = []): array
    {
        return array_merge([
            'name' => $uziPilotResponse->uziNumber,
            'password' => Hash::make(random_bytes(32)),
            'password_updated_at' => now(),
            'is_admin' => $uziPilotResponse->hasAnyRole(config('uzi.admin_roles')),
            'onboarded' => true,
            'active' => true,
            'created_by' => null,
            'organisation_id' => null,
        ], $override);
    }

    private function queryUziWhitelist(string $uziNumber): Builder
    {
        return UziWhitelist::active()->whereUziNumber($uziNumber);
    }

    private function uziNumberOnWhitelist(string $uziNumber): bool
    {
        return $this->queryUziWhitelist($uziNumber)->exists();
    }

    /**
     * Check if user is on uzi whitelist, if so set name and created_by from whitelist.
     * @param string $uziNumber
     * @return array
     */
    private function getUziWhitelistFields(string $uziNumber): array
    {
        /** @var ?UziWhitelist $whitelist */
        $whitelist =  $this->queryUziWhitelist($uziNumber)->first();
        if ($whitelist === null) {
            return [];
        }

        return [
            'name' => $whitelist->name,
            'created_by' => $whitelist->created_by,
        ];
    }
}
