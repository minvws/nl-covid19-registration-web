<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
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
     * Login, go to home.
     */
    public function testLogin(): void
    {
        $password = $this->faker->password;
        $user = User::factory()->create(['password' => bcrypt($password)]);
        $response = $this
            ->post('/'.config('routes.login'), [
                'email'    => $user->email,
                'password' => $password,
            ]);
        $response->assertStatus(302)
            ->assertRedirect('/'.config('routes.vaccinations').'/create');
    }

    /**
     * Login, go to home.
     */
    public function testLoginAdmin(): void
    {
        $password = $this->faker->password;
        $user = User::factory()->create(['password' => bcrypt($password), 'is_admin' => true]);
        $response = $this
            ->post('/'.config('routes.login'), [
                'email'    => $user->email,
                'password' => $password,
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
     * An other basic test example.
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
}
