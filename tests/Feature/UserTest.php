<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

/**
 * Class UserTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Check the user create page functions.
     */
    public function testUserCreateNotAuthenticated(): void
    {
        $response = $this
            ->get('/' . config('routes.users') . '/create');
        $response->assertStatus(302);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserCreateNotAdmin(): void
    {
        $user = $this->setupUser();
        Log::shouldReceive('alert')
            ->withArgs(function ($message, $args) use ($user) {
                return $message === 'Non admin user visiting admin route' && array_diff(
                    $args,
                    [
                        'user_id' => $user->id,
                        'ip_address' => request()->ip()
                        ]
                ) === [];
            });
        $response = $this
            ->actingAs($user)
            ->get('/' . config('routes.users') . '/create');
        $response->assertStatus(403);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserCreate(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $response = $this
            ->actingAs($user)
            ->get('/' . config('routes.users') . '/create');
        $response->assertStatus(200);
    }

    /**
     * Check the user can be stored.
     */
    public function testUserStore(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $response = $this
            ->actingAs($user)
            ->call('post', '/' . config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);

        $userId = User::get()->last()->id;
        $response->assertRedirect('/' . config('routes.users') . '/' . $userId . '/edit/')
            ->assertSessionHas('password'); // for printing
        $this->assertCount(2, User::all());
    }

    /**
     * Check the user field validations.
     */
    public function testUserStoreValidation(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $response = $this
            ->actingAs($user)
            ->call('post', '/' . config('routes.users'));
        $response->assertRedirect('')
            ->assertSessionHasErrors('name')
            ->assertSessionHasErrors('email');
        $this->assertCount(1, User::all());
    }

    /**
     * Check the user create page functions.
     */
    public function testUserEdit(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $otherUser = $this->setupUser([
            'onboarded' => false,
        ]);
        $response = $this
            ->actingAs($user)
            ->get('/' . config('routes.users') . '/' . $otherUser->id . '/edit');
        $response->assertStatus(200);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserEditOnboarded(): void
    {
        $email = $this->faker->unique()->email;
        $user = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($user)
            ->call('post', '/' . config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $email,
            ]);
        /** @var User $newUser */
        $newUser = User::whereEmail($email)->first();
        $newUser->onboarded = true;
        $newUser->save();
        $response = $this
            ->actingAs($user)
            ->get('/' . config('routes.users') . '/' . $newUser->id . '/edit');
        $response->assertStatus(200);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserUpdateValidation(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $response = $this
            ->actingAs($user)
            ->call('post', '/' . config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);
        $response->assertRedirect();
        /** @var RedirectResponse $response */
        $response2 = $this
            ->actingAs($user)
            ->call('put', str_replace('/edit', '', $response->getTargetUrl()), [
                'code' => $this->faker->numerify('######')
            ]);
        $response2->assertRedirect($response->getTargetUrl())->assertSessionHasErrors();
    }

    /**
     * Check the user create page functions.
     */
    public function testUserCanNotEditUser(): void
    {
        $admin1 = $this->setupUser(['is_admin' => true]);
        $admin2 = $this->setupUser(['is_admin' => true]);
        $otherUser = User::factory()->create([
            'onboarded' => false,
            'created_by' => $admin2->id
        ]);
        $response = $this
            ->actingAs($admin1)
            ->get('/' . config('routes.users') . '/' . $otherUser->id . '/edit');
        $response->assertStatus(404);
        $response = $this
            ->actingAs($admin1)
            ->put('/' . config('routes.users') . '/' . $otherUser->id, [
                'code' => 123456
            ]);
        $response->assertStatus(404);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserCanManipulateUser(): void
    {
        $admin1 = $this->setupUser(['is_admin' => true]);
        $admin2 = $this->setupUser(['is_admin' => true]);
        $otherUser = User::factory()->create([
            'onboarded' => false,
            'created_by' => $admin2->id
        ]);
        $response = $this
            ->actingAs($admin1)
            ->post('/' . config('routes.users') . ".toggle-active/" . $otherUser->id);
        $response->assertStatus(404);
        $response = $this
            ->actingAs($admin1)
            ->post('/' . config('routes.users') . ".reset-pass/" . $otherUser->id);
        $response->assertStatus(404);
        $response = $this
            ->actingAs($admin1)
            ->post('/' . config('routes.users') . ".reset-2fa/" . $otherUser->id);
        $response->assertStatus(404);
        $response = $this
            ->actingAs($admin1)
            ->post('/' . config('routes.users') . ".regenerate/" . $otherUser->id);
        $response->assertStatus(404);
        $response = $this
            ->actingAs($admin1)
            ->post('/' . config('routes.users') . ".delete-session/" . $otherUser->id);
        $response->assertStatus(404);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserCannotManipulateUser(): void
    {
        $admin = $this->setupUser(['is_admin' => true]);
        $otherUser = User::factory()->create([
            'onboarded' => false,
        ]);
        $response = $this
            ->actingAs($admin)
            ->post('/' . config('routes.users') . ".toggle-active/" . $otherUser->id);
        $response->assertStatus(302);
        $response = $this
            ->actingAs($admin)
            ->post('/' . config('routes.users') . ".reset-pass/" . $otherUser->id);
        $response->assertStatus(200);
        $response = $this
            ->actingAs($admin)
            ->post('/' . config('routes.users') . ".reset-2fa/" . $otherUser->id);
        $response->assertStatus(200);
        $response = $this
            ->actingAs($admin)
            ->post('/' . config('routes.users') . ".regenerate/" . $otherUser->id);
        $response->assertStatus(302);
        $response = $this
            ->actingAs($admin)
            ->post('/' . config('routes.users') . ".delete-session/" . $otherUser->id);
        $response->assertStatus(302);
    }
}
