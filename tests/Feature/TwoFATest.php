<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Services\Google2FA;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

/**
 * Class TwoFATest.
 *
 * @package Tests\Feature
 * @author annejan@noprotocol.nl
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
        foreach (User::all() as $u) {
            $u->delete();
        }
        $admin = $this->setupUser(['is_admin' => true]);
        $email = $this->faker->unique()->safeEmail;
        $this
            ->actingAs($admin)
            ->call('post', '/' . config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $email,
            ]);
        /** @var User $user */
        $user = User::whereEmail($email)->get()->last();
        $this->assertFalse($user->onboarded);
        $response = $this
            ->actingAs($admin)
            ->call('put', '/' . config('routes.users') . '/' . $user->id, [
                'code' => $this->faker->numerify('######')
            ]);
        $response->assertRedirect('/' . config('routes.users') . '/' . $user->id . '/edit')
            ->assertSessionHasErrors('code');
        /** @var User $user */
        $user = User::whereEmail($email)->get()->last();
        $this->assertFalse($user->onboarded);
    }

    /**
     * Check the onboarding 2fa validation.
     */
    public function testUserUpdate2FaValidation(): void
    {
        $email = $this->faker->unique()->email;

        $admin = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($admin)
            ->call('post', '/' . config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $email,
            ]);

        /** @var User $user */
        $user = User::whereEmail($email)->get()->first();
        $this->assertFalse($user->onboarded);

        $engine = new Google2FA();
        $response = $this
            ->actingAs($admin)
            ->call('put', '/' . config('routes.users') . '/' . $user->id, [
                'code' => $engine->getCurrentOtp(decrypt($user->two_factor_secret))
            ]);
        $response->assertRedirect('/' . config('routes.users') . '/create')
            ->assertSessionDoesntHaveErrors();

        /** @var User $user */
        $user = User::get()->last();
        $this->assertTrue($user->onboarded);
    }
}
