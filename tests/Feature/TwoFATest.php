<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Fortify\TwoFactorAuthenticationProvider;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

/**
 * Class TwoFATest.
 *
 * @package Tests\Feature
 * @author brouwer@annejan.com
 */
class TwoFATest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Check the onboarding 2fa validation.
     */
    public function testUserUpdate2FaValidationFail(): void
    {
        $admin = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($admin)
            ->call('post', '/'.config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);

        /** @var User $user */
        $user = User::get()->last();
        $this->assertFalse($user->onboarded);
        $response = $this
            ->actingAs($admin)
            ->call('put', '/'.config('routes.users').'/'.User::get()->last()->id, [
                'code' => $this->faker->numerify('######')
            ]);
        $response->assertRedirect('')
            ->assertSessionHasErrors('code');
        /** @var User $user */
        $user = User::get()->last();
        $this->assertFalse($user->onboarded);
    }

    /**
     * Check the onboarding 2fa validation.
     */
    public function testUserUpdate2FaValidation(): void
    {
        $admin = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($admin)
            ->call('post', '/'.config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);
        /** @var User $user */
        $user = User::get()->last();
        $engine = new Google2FA;
        $response = $this
            ->actingAs($admin)
            ->call('put', '/'.config('routes.users').'/'.User::get()->last()->id, [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response->assertRedirect('/'.config('routes.users').'/create')
            ->assertSessionDoesntHaveErrors();
        /** @var User $user */
        $user = User::get()->last();
        $this->assertTrue($user->onboarded);
    }
}
