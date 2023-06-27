<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Responses\OidcLoginResponse;
use App\Models\LoginActivity;
use App\Models\User;
use App\Services\UziPilot\UziPilotResponse;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;

class LoginActivityTest extends TestCase
{
    use WithFaker;

    /**
     * Login, two-factor, go to vaccination create page.
     */
    public function testLogin(): void
    {
        $user = User::factory()->create();
        $response = $this
            ->post('/login', [
                'email'    => $user->email,
                'password' => 'password',
            ]);

        $loginActivityCount = LoginActivity::whereUserId($user->id)
            ->whereLoggedInFrom(LoginActivity::FROM_USERNAME_PASSWORD)
            ->count();
        self::assertSame(1, $loginActivityCount);

        $response
            ->assertStatus(302)
            ->assertRedirect('/two-factor-challenge');
    }


    public function testUziLogin(): void
    {
        $this->markTestSkipped(
            'This test requires the UziPilotResponse to contain the login method, which is not yet implemented.'
        );

        $uziPilotResponse = new UziPilotResponse(
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "123456789",
            roleCodes: $this->faker->randomElements(config('uzi.allowed_roles')),
        );

        $uziLoginCallbackHandler = new OidcLoginResponse((object) []);
        $uziLoginCallbackHandler->handleUziPilotLogin($uziPilotResponse);

        $user = Auth::user();

        $loginActivityCount = LoginActivity::whereUserId($user->id)
            ->whereLoggedInFrom(LoginActivity::FROM_UZIPILOT_DIGID)
            ->count();
        self::assertSame(1, $loginActivityCount);

        self::assertSame($uziPilotResponse->email, $user->email);
        self::assertSame($uziPilotResponse->uziNumber, $user->name);
    }
}
