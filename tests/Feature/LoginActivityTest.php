<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\LoginActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;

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
}
