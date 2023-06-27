<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Http\Responses\OidcLoginResponse;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use App\Services\UziPilot\UziPilotLoa;
use App\Services\UziPilot\UziPilotResponse;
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

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "",
            roleCodes: [],
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);
    }

    public function testUziLoginRolesEmpty(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('UZI role not Doctor, Assistant, Nurse or Pharmacist');

        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [],
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);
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

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [],
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $response = $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);

        $currentUser = Auth::user();

        self::assertSame($uziPilotResponse->email, $currentUser->email);
        self::assertSame($uziWhitelist->name, $currentUser->name);
        self::assertSame($uziWhitelist->created_by, $currentUser->created_by);

        self::assertSame(RouteServiceProvider::HOME, $response->getTargetUrl());
    }

    public function testUziLoginDisallowedRole(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('UZI role not Doctor, Assistant, Nurse or Pharmacist');

        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [UziConstants::UZI_ROLE_DENTIST],
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);
    }

    public function testUziLoginCreatedUser(): void
    {
        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: $this->faker->randomElements(config('uzi.allowed_roles')),
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);

        $currentUser = Auth::user();

        self::assertSame($uziPilotResponse->email, $currentUser->email);
        self::assertSame($uziPilotResponse->uziNumber, $currentUser->name);
        self::assertSame($uziPilotResponse->hasAnyRole(config('uzi.admin_roles')), $currentUser->is_admin);
        self::assertTrue($currentUser->onboarded);
        self::assertTrue($currentUser->active);
        self::assertNull($currentUser->created_by);
        self::assertNull($currentUser->organisation_id);
    }

    public function testUziLoginAdminCreatedUser(): void
    {
        Config::set('oidc.minimum_loa', UziPilotLoa::HIGH->value);

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: $this->faker->randomElements(config('uzi.admin_roles')),
            loa: UziPilotLoa::HIGH,
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);

        $currentUser = Auth::user();

        self::assertSame($uziPilotResponse->email, $currentUser->email);
        self::assertSame($uziPilotResponse->uziNumber, $currentUser->name);
        self::assertTrue($currentUser->onboarded);
        self::assertTrue($currentUser->active);
        self::assertTrue($currentUser->is_admin);
        self::assertNull($currentUser->created_by);
        self::assertNull($currentUser->organisation_id);
    }
}
