<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotLoaException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Models\LoginActivity;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use App\Services\UziPilot\UziPilotLoa;
use App\Services\UziPilot\UziPilotResponse;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use MinVWS\OpenIDConnectLaravel\Http\Responses\LoginResponseHandlerInterface;
use Symfony\Component\HttpFoundation\Response;

class OidcLoginResponseHandler implements LoginResponseHandlerInterface
{
    protected ?UziPilotLoa $minimumLoa = null;

    public function __construct()
    {
        $minimumLoaValue = config('oidc.minimum_loa');
        if (!empty($minimumLoaValue)) {
            $this->minimumLoa = UziPilotLoa::from($minimumLoaValue);
        }
    }

    /**
     * Log the user in and redirect to home page
     * @throws UziPilotNoUziNumberException
     * @throws Exception
     */
    public function handleLoginResponse(object $userInfo): Response
    {
        $uziPilotResponse = UziPilotResponse::getFromUserInfo($userInfo);
        if (empty($uziPilotResponse->uziNumber)) {
            throw new UziPilotNoUziNumberException();
        }

        if (!UziPilotLoa::isEqualOrHigher($this->minimumLoa, $uziPilotResponse->loa)) {
            throw new UziPilotLoaException(
                minimumLoa: $this->minimumLoa,
                currentLoa: $uziPilotResponse->loa,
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
        $user->name = $uziPilotResponse->name;
        $user->save();

        LoginActivity::createForUser($user, $uziPilotResponse->authMethod);

        Session::put('login_method', $uziPilotResponse->authMethod);
        Auth::login($user);

        return new RedirectResponse(RouteServiceProvider::HOME);
    }

    /**
     * @throws Exception
     */
    protected function getUserFields(UziPilotResponse $uziPilotResponse, array $override = []): array
    {
        return array_merge([
            'name' => $uziPilotResponse->name,
            'password' => Hash::make(random_bytes(32)),
            'password_updated_at' => now(),
            'is_admin' => $uziPilotResponse->hasAnyRole(config('uzi.admin_roles')),
            'onboarded' => true,
            'active' => true,
            'created_by' => null,
            'organisation_id' => null,
            'auth_method' => 'digid_mock',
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
