<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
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
            ->get('/'.config('routes.users').'/create');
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
                        $args, [
                        'user_id' => $user->id,
                        'ip_address' => request()->ip()
                    ]) === [];
            });
        $response = $this
            ->actingAs($user)
            ->get('/'.config('routes.users').'/create');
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
            ->get('/'.config('routes.users').'/create');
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
            ->call('post', '/'.config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);
        // User::get()->last()->id may not respond with the newly inserted user id
        $response->assertRedirect('/'.config('routes.users').'/'.($user->id + 1).'/edit/')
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
            ->get('/'.config('routes.users').'/'.$otherUser->id.'/edit');
        $response->assertStatus(200);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserEditOnboarded(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($user)
            ->call('post', '/'.config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);
        /** @var User $newUser */
        $newUser = User::get()->last();
        $newUser->onboarded = true;
        $newUser->save();
        $response = $this
            ->actingAs($user)
            ->get('/'.config('routes.users').'/'.User::get()->last()->id.'/edit');
        $response->assertStatus(302);
    }

    /**
     * Check the user create page functions.
     */
    public function testUserUpdateValidation(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        $this
            ->actingAs($user)
            ->call('post', '/'.config('routes.users'), [
                'name' => $this->faker->name,
                'email' => $this->faker->unique()->email,
            ]);
        $userId = User::get()->last()->id;
        $response = $this
            ->actingAs($user)
            ->call('put', '/'.config('routes.users').'/'.$userId, [
                'code' => $this->faker->numerify('######')
            ]);
        $response->assertRedirect(config('routes.users').'/'.$userId.'/edit')->assertSessionHasErrors();
    }
}
