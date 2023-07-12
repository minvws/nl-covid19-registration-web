<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Responses\OidcLoginResponseHandler;
use App\Models\LoginActivity;
use App\Models\User;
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
        $userInfo = $this->getUserInfo([
            'auth_method' => 'digid',
        ]);

        $uziLoginCallbackHandler = new OidcLoginResponseHandler();
        $uziLoginCallbackHandler->handleLoginResponse($userInfo);

        $user = Auth::user();

        $loginActivityCount = LoginActivity::whereUserId($user->id)
            ->whereLoggedInFrom(LoginActivity::FROM_UZIPILOT_DIGID)
            ->count();
        self::assertSame(1, $loginActivityCount);

        self::assertSame("B de Bouwer", $user->name);
        self::assertSame("123456789@uzi.pas", $user->email);
        self::assertSame('123456789', $user->uzi_number);
    }

    protected function getUserInfo(array $override = []): object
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
        ], $override)), false, 512, JSON_THROW_ON_ERROR);
    }
}
