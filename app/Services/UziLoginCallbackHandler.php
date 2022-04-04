<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use MinVWS\PUZI\Laravel\Exceptions\UziException;
use Minvws\UziPhpLaravel\Contracts\UziLoginCallbackHandlerInterface;
use Minvws\UziPhpLaravel\UziUser;

class UziLoginCallbackHandler implements UziLoginCallbackHandlerInterface
{
    /**
     * @throws UziException
     */
    public function handleUziLogin(UziUser $uziUser): RedirectResponse
    {
        if (empty($uziUser->uziNumber)) {
            throw new UziException('User does not have an valid uziNumber');
        }

        try {
            if (!$uziUser->hasAnyRole(config('uzi.allowed_roles'))) {
                throw new UziException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
            }

            $user = User::firstOrCreate(
                ['email' => $uziUser->email],
                $this->getUserData($uziUser)
            );
        } catch (UziException) {
            // User does not have valid role, check if user is on whitelist
            $uziWhitelist = $this->getUziWhitelist($uziUser->uziNumber);
            $user = User::firstOrCreate(
                ['email' => $uziUser->email],
                $this->getUserData($uziUser, [
                    'name' => $uziWhitelist->name,
                ])
            );
        }
        /** @var User $user */
        Auth::login($user);
        return new RedirectResponse(RouteServiceProvider::HOME);
    }

    /**
     * @throws UziException|Exception
     */
    private function getUserData(UziUser $uziUser, array $override = []): array
    {
        return array_merge([
            'name' => $uziUser->uziNumber,
            'password' => Hash::make(random_bytes(32)),
            'password_updated_at' => now(),
            'is_admin' => $uziUser->hasAnyRole(config('uzi.admin_roles')),
            'onboarded' => true,
            'active' => true,
            'created_by' => null,
            'organisation_id' => null,
        ], $override);
    }

    /**
     * @throws UziException
     */
    private function getUziWhitelist(string $uziNumber): UziWhitelist
    {
        if (!UziWhitelist::whereUziNumber($uziNumber)->whereActive(true)->exists()) {
            throw new UziException('User is not in UZI Whitelist');
        }

        /** @var UziWhitelist $whitelist */
        $whitelist =  UziWhitelist::whereUziNumber($uziNumber)->whereActive(true)->firstOrFail();
        return $whitelist;
    }
}
