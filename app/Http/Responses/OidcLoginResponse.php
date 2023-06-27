<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotLoaException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use App\Services\UziPilot\UziPilotLoa;
use App\Services\UziPilot\UziPilotResponse;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use MinVWS\OpenIDConnectLaravel\Http\Responses\LoginResponseInterface;
use Symfony\Component\HttpFoundation\Response;

class OidcLoginResponse implements LoginResponseInterface
{
    public function __construct(
        protected object $userInfo
    ) {
    }

    /**
     * Log the user in and redirect to home page..
     *
     * @param Request $request
     * @return Response
     * @throws UziPilotNoUziNumberException|Exception
     */
    public function toResponse($request): Response
    {
        $uziPilotResponse = UziPilotResponse::getFromUserInfo($this->userInfo);

        return $this->handleUziPilotLogin($uziPilotResponse);
    }

    /**
     * @throws UziPilotNoUziNumberException
     * @throws Exception
     */
    public function handleUziPilotLogin(UziPilotResponse $uziPilotResponse): RedirectResponse
    {
        if (empty($uziPilotResponse->uziNumber)) {
            throw new UziPilotNoUziNumberException();
        }

        $minimumLoa = UziPilotLoa::from(config('oidc.minimum_loa'));
        if ($uziPilotResponse->loa !== $minimumLoa) {
            throw new UziPilotLoaException(
                currentLoa: $uziPilotResponse->loa,
                expectedLoa: $minimumLoa,
            );
        }

        if (
            !$uziPilotResponse->hasAnyRole(config('uzi.allowed_roles'))
            && !$this->uziNumberOnWhitelist($uziPilotResponse->uziNumber)
        ) {
            throw new UziPilotAuthException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
        }

        /** @var User $user */
        $user = User::firstOrCreate(
            ['email' => $uziPilotResponse->email],
            $this->getUserFields($uziPilotResponse, $this->getUziWhitelistFields($uziPilotResponse->uziNumber))
        );

        // Always check if the uzi role is an admin role. It will probably never change (otherwise uzi number will
        // change too and this becomes a complete new user), but just in case of exceptions, we do an extra check
        $user->is_admin = $uziPilotResponse->hasAnyRole(config('uzi.admin_roles'));
        $user->save();

        Auth::login($user);

        // TODO: Add login activity based on login method
        // LoginActivity::createForUser($user, LoginActivity::FROM_UZIPILOT_DIGID);

        return new RedirectResponse(RouteServiceProvider::HOME);
    }

    /**
     * @throws Exception
     */
    protected function getUserFields(UziPilotResponse $uziPilotResponse, array $override = []): array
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

    protected function queryUziWhitelist(string $uziNumber): Builder
    {
        return UziWhitelist::active()->whereUziNumber($uziNumber);
    }

    protected function uziNumberOnWhitelist(string $uziNumber): bool
    {
        return $this->queryUziWhitelist($uziNumber)->exists();
    }

    /**
     * Check if user is on uzi whitelist, if so set name and created_by from whitelist.
     * @param string $uziNumber
     * @return array
     */
    protected function getUziWhitelistFields(string $uziNumber): array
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
