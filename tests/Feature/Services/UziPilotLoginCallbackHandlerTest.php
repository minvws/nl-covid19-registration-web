<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Http\Responses\OidcLoginResponseHandler;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use App\Services\UziPilot\UziPilotLoa;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use MinVWS\PUZI\UziConstants;
use Tests\Feature\TestCase;

/**
 * Class UziMaxLoginCallbackHandlerTest.
 *
 * @author rick@rl-webdiensten.nl
 */
class UziPilotLoginCallbackHandlerTest extends TestCase
{
    use WithFaker;

    public function testUziLoginNumberMayNotBeEmpty(): void
    {
        $this->expectException(UziPilotNoUziNumberException::class);

        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $userInfo = $this->getUserInfo([
            'uzi_id' => '',
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);
    }

    public function testUziLoginRolesEmpty(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('UZI role not Doctor, Assistant, Nurse or Pharmacist');

        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $userInfo = $this->getUserInfo([
            'relations' => [
                [
                    'ura' => '1234567890',
                    'roles' => [],
                ]
            ],
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);
    }

    public function testUziLoginRolesEmptyWithWhitelist(): void
    {
        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $user = User::create([
            'name' => $this->faker->name(),
            'email' => $this->faker->email(),
            'password' => Hash::make(random_bytes(32)),
            'is_admin' => false,
        ]);
        $uziWhitelist = UziWhitelist::create([
            'name' => $this->faker->name(),
            'uzi_number' => '123456789',
            'created_by' => $user->id,
        ]);

        $userInfo = $this->getUserInfo([
            'initials' => 'B',
            'surname_prefix' => 'de',
            'surname' => 'Bouwer',
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $response = $uziLoginCallbackHandler->handleLoginResponse($userInfo);

        $currentUser = Auth::user();

        self::assertSame('123456789@uzi.pas', $currentUser->email);
        self::assertSame("B de Bouwer", $currentUser->name);
        self::assertSame($uziWhitelist->created_by, $currentUser->created_by);

        self::assertSame(RouteServiceProvider::HOME, $response->getTargetUrl());
    }

    public function testUziLoginDisallowedRole(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('UZI role not Doctor, Assistant, Nurse or Pharmacist');

        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $userInfo = $this->getUserInfo([
            'relations' => [
                [
                    'ura' => '1234567890',
                    'roles' => [
                        UziConstants::UZI_ROLE_MIDWIFE
                    ],
                ]
            ],
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);
    }

    public function testUziLoginCreatedUser(): void
    {
        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $userInfo = $this->getUserInfo();

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);

        $currentUser = Auth::user();

        self::assertSame('123456789@uzi.pas', $currentUser->email);
        self::assertSame('B de Bouwer', $currentUser->name);
        self::assertTrue($currentUser->onboarded);
        self::assertTrue($currentUser->active);
        self::assertNull($currentUser->created_by);
        self::assertNull($currentUser->organisation_id);
    }

    public function testUziLoginAdminCreatedUser(): void
    {
        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $userInfo = $this->getUserInfo([
            'relations' => [
                [
                    'ura' => '1234567890',
                    'roles' => $this->faker->randomElements(config('uzi.admin_roles')),
                ]
            ],
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);

        $currentUser = Auth::user();

        self::assertSame('123456789@uzi.pas', $currentUser->email);
        self::assertSame('B de Bouwer', $currentUser->name);
        self::assertTrue($currentUser->onboarded);
        self::assertTrue($currentUser->active);
        self::assertTrue($currentUser->is_admin);
        self::assertNull($currentUser->created_by);
        self::assertNull($currentUser->organisation_id);
    }

    protected function getUserInfo(array $attributes = []): object
    {
        return json_decode(json_encode(array_merge([
            'iss' => '1',
            'exp' => 2,
            'nbf' => 3,
            'uzi_id' => '123456789',
            'initials' => 'B',
            'surname_prefix' => 'de',
            'surname' => 'Bouwer',
            'relations' => [
                [
                    'ura' => '1234567890',
                    'roles' => $this->faker->randomElements(config('uzi.allowed_roles')),
                ]
            ],
            'loa_authn' => 'http://eidas.europa.eu/LoA/high',
            'auth_method' => 'digid_mock',
        ], $attributes), JSON_THROW_ON_ERROR), false, 512, JSON_THROW_ON_ERROR);
    }
}
