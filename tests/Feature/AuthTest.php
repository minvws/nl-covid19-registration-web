<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\Google2FA;
use App\Providers\TwoFactorAuthenticationProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

/**
 * Class AuthTest.
 *
 * @author annejan@badge.team
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * login failed get redirected.
     */
    public function testLoginFail(): void
    {
        $response = $this
            ->post('/'.config('routes.login'), [
                'email'    => 'annejan@noprotocol.nl',
                'password' => 'badPass',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('')
            ->assertSessionHasErrors()
            ->assertSessionHas('_old_input', [
                'email'  => 'annejan@noprotocol.nl',
            ]);
    }

    /**
     * Login, two-factor, go to vaccination create page.
     */
    public function testLogin(): void
    {
        $engine = new Google2FA;
        $user = User::factory()->create();
        $response = $this
            ->post('/'.config('routes.login'), [
                'email'    => $user->email,
                'password' => 'password',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/two-factor-challenge');
        $response = $this
            ->post('/two-factor-challenge', [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/'.config('routes.vaccinations').'/create');
    }

    /**
     * Login, two-factor, go to registrant create page.
     */
    public function testLoginAdmin(): void
    {
        $engine = new Google2FA;
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this
            ->post('/'.config('routes.login'), [
                'email'    => $user->email,
                'password' => 'password',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/two-factor-challenge');
        $response = $this
            ->post('/two-factor-challenge', [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/'.config('routes.users').'/create');
    }

    /**
     * Check the logout functionality.
     */
    public function testLogout(): void
    {
        $user = User::factory()->create();
        $response = $this
            ->actingAs($user)
            ->post('/'.config('routes.logout'));
        $response->assertStatus(302)
            ->assertRedirect('');
    }

    /**
     * No password reset.
     */
    public function testUserCanNotResetPassword()
    {
        $response = $this->get('/forgot-password');
        $response->assertStatus(404);
    }

    /**
     * No registration allowed
     */
    public function testRegister(): void
    {
        $this->assertEmpty(User::all());
        $password = $this->faker->password(8, 20);
        $email = $this->faker->email;
        $response = $this
            ->post('/whoep', [
                'name'                  => $this->faker->name,
                'email'                 => $email,
                'password'              => $password,
                'password_confirmation' => $password,
            ]);
        $response->assertStatus(404);
        $this->assertEmpty(User::all());
    }

    /**
     * Application JS can be fetched as a logged-in user.
     *
     * @return void
     */
    public function testAuthGetJs()
    {
        $user = $this->setupUser();
        $response = $this->actingAs($user)
            ->get('/js/app.js');

        $response->assertStatus(200);
    }

    /**
     * Application JS can be fetched as a logged-in, onboarded user.
     *
     * @return void
     */
    public function testAuthNoOnboardedNoJs()
    {
        $user = $this->setupUser([
            'onboarded' => false
        ]);
        $response = $this->actingAs($user)
            ->get('/js/app.js');

        $response->assertStatus(403);
    }
}
