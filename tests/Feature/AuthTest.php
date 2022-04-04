<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\AssetController;
use App\Models\User;
use App\Services\Google2FA;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

/**
 * Class AuthTest.
 *
 * @author annejan@noprotocol.nl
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
            ->post('/' . config('routes.login'), [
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
        $engine = new Google2FA();
        $user = User::factory()->create();
        $response = $this
            ->post('/' . config('routes.login'), [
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
            ->assertRedirect('/' . config('routes.vaccinations') . '/create');
    }

    /**
     * Login, two-factor, go to registrant create page.
     */
    public function testLoginAdmin(): void
    {
        $engine = new Google2FA();
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this
            ->post('/' . config('routes.login'), [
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
            ->assertRedirect('/' . config('routes.users') . '/create');
    }

    /**
     * Check the logout functionality.
     */
    public function testLogout(): void
    {
        $user = User::factory()->create();
        $response = $this
            ->actingAs($user)
            ->post('/' . config('routes.logout'));
        $response->assertStatus(302)
            ->assertRedirect('');
        $response->assertSessionHas('_token');
        $response->assertSessionHas('_flash');
        // Session store should *only* consist of '_token' and '_flash'
        $this->assertCount(2, app('session.store')->all());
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
     * Application PDF can be fetched as a logged-in user.
     *
     * @return void
     */
    public function testAuthGetPdf()
    {
        $pdf = reset(AssetController::$PDF);
        $user = $this->setupUser();
        $response = $this->actingAs($user)
            ->get('/pdf/' . $pdf);

        $response->assertStatus(200);
    }

    /**
     * @return void
     */
    public function testFailedLoginAttemptsAreLogged()
    {
        Log::shouldReceive('alert')
            ->withArgs(function ($message, $args) {
                return $message === 'Failed login attempt' && array_diff(
                    $args,
                    [
                        'user_id' => null,
                        'email' => 'annejan@noprotocol.nl',
                        'ip_address' => request()->ip()
                    ]
                ) === [];
            });
        $this->post('/' . config('routes.login'), [
            'email'    => 'annejan@noprotocol.nl',
            'password' => 'badPass',
        ]);
    }

    /**
     * @return void
     */
    public function testFaileLoginAttemptsAreLoggedWithUser()
    {
        $user = $this->setupUser();
        Log::shouldReceive('alert')
            ->withArgs(function ($message, $args) use ($user) {
                return $message === 'Failed login attempt' && array_diff(
                    $args,
                    [
                            'user_id' => $user->id,
                            'email' => 'annejan@noprotocol.nl',
                            'ip_address' => request()->ip()
                    ]
                ) === [];
            });
        $this->actingAs($user)
            ->post('/' . config('routes.login'), [
            'email'    => 'annejan@noprotocol.nl',
            'password' => 'badPass',
        ]);
    }

    /**
     * Login, two-factor, go to profile page.
     */
    public function testFirstLoginRedirect(): void
    {
        $engine = new Google2FA();
        $user = User::factory()->create([
            'password_updated_at' => null
        ]);
        $response = $this
            ->post('/' . config('routes.login'), [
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
            ->assertRedirect('/user/profile');
        Log::shouldReceive('alert')
            ->withArgs(function ($message, $args) use ($user) {
                return $message === 'User without self chosen password attempting usage' && array_diff(
                    $args,
                    [
                        'user_id' => $user->id,
                        'ip_address' => request()->ip()
                        ]
                ) === [];
            });
        $response = $this
            ->actingAs($user)
            ->get('/' . config('routes.vaccinations') . '/create');
        $response->assertStatus(403);
    }

    /**
     * Login, two-factor, update password
     */
    public function testFirstLoginPasswordUpdate(): void
    {
        $engine = new Google2FA();
        $user = User::factory()->create([
            'password_updated_at' => null
        ]);
        $response = $this
            ->post('/' . config('routes.login'), [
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
            ->assertRedirect('/user/profile');
        $response = $this
            ->post('/' . config('routes.users') . '.change-password', [
                'current_password' => 'password',
                'password' => 'newpassword1111111',
                'password_confirmation' => 'newpassword1111111',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/');
        $updatedUser = User::where('id', $user->id)->first();
        $this->assertNotNull($updatedUser->password_updated_at);
    }

    /**
     * Change password validation errors
     */
    public function testChangePasswordValidationErrors(): void
    {
        $engine = new Google2FA();
        $user = User::factory()->create();
        $response = $this
            ->post('/' . config('routes.login'), [
                'email'    => $user->email,
                'password' => 'password',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/two-factor-challenge');
        $this
            ->post('/two-factor-challenge', [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response = $this
            ->post('/' . config('routes.users') . '.change-password', [
                'current_password' => 'INCORRECT',
                'password' => 'newpassword',
                'password_confirmation' => 'newpassword',
            ]);
        $response->assertSessionHasErrors([
            'current_password' => __('The provided password does not match your current password.')
        ]);
        $response = $this
            ->post('/' . config('routes.users') . '.change-password', [
                'current_password' => 'password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);
        $response->assertSessionHasErrors([
            'password' => __('The chosen password is identical to the current password.')
        ]);
        $response = $this
            ->post('/' . config('routes.users') . '.change-password', [
                'current_password' => 'password',
                'password' => 'newpassword',
                'password_confirmation' => 'nwepasswrod',
            ]);
        $response->assertSessionHasErrors([
            'password_confirmation' => __('The password confirmation does not match the password.')
        ]);
    }

    // TODO: test password update failure 302 reponse with validation errors

    /**
     * Login, two-factor, go to vaccination create page.
     */
    public function testLoginCaseInsensitive(): void
    {
        $engine = new Google2FA();
        $user = User::factory()->create([
            'email' => 'HeNkDeVrIeS@annejan.com'
        ]);
        $response = $this
            ->post('/' . config('routes.login'), [
                'email'    => 'hEnKdEvRiEs@annejan.com',
                'password' => 'password',
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/two-factor-challenge');
        $response = $this
            ->post('/two-factor-challenge', [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/' . config('routes.vaccinations') . '/create');
    }
}
