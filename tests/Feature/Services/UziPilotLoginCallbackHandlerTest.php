<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Exceptions\UziPilotAuthException;
use App\Exceptions\UziPilotNoUziNumberException;
use App\Models\User;
use App\Models\UziWhitelist;
use App\Providers\RouteServiceProvider;
use App\Services\UziPilot\UziPilotLoginCallbackHandler;
use App\Services\UziPilot\UziPilotResponse;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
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

        $uziPilotResponse = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "",
            roleCodes: [],
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);
    }

    public function testUziLoginRolesEmpty(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('UZI role not Doctor, Assistant, Nurse or Pharmacist');

        $uziPilotResponse = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [],
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);
    }

    public function testUziLoginRolesEmptyWithWhitelist(): void
    {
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
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [],
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $response = $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);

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

        $uziPilotResponse = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: [UziConstants::UZI_ROLE_DENTIST],
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);
    }

    public function testUziLoginCreatedUser(): void
    {
        $uziPilotResponse = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: $this->faker->randomElements(config('uzi.allowed_roles')),
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);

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
        $uziPilotResponse = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: $this->faker->randomElements(config('uzi.admin_roles')),
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziPilotResponse);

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
