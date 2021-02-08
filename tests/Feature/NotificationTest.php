<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use SodiumException;
use Tests\TestCase;

/**
 * Class NotificationTest.
 *
 * @author annejan@noprotocol.nl
 */
class NotificationTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * No notifications is no need to be able to view this page.
     * @return void
     */
    public function testNoNotificationRedirect()
    {
        $user = $this->setupUser();
        $this->actingAs($user)
            ->get(config('routes.notifications'))
            ->assertRedirect(config('routes.vaccinations') . '/create');
    }

    /**
     * Notifications page exists.
     * @return void
     */
    public function testNotification()
    {
        $user = $this->setupUser();
        UserNotification::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->actingAs($user)
            ->get(config('routes.notifications'))
            ->assertStatus(200)
            ->assertViewHas('notifications');
    }

    /**
     * No unhandled notifications is no need to be able to view this page.
     * @return void
     */
    public function testNoUnhandledNotificationRedirect()
    {
        $user = $this->setupUser();
        UserNotification::factory()->create([
            'user_id' => $user->id,
            'resolved_at' => now(),
        ]);
        $this->actingAs($user)
            ->get(config('routes.notifications'))
            ->assertRedirect(config('routes.vaccinations') . '/create');
    }

    /**
     * Assert that the user can only mark their own notifications as read
     */
    public function testUserCanOnlyResolveOwnNotifications(): void
    {
        $user1 = $this->setupUser();
        $user2 = User::factory()->create();

        $notification1 = UserNotification::factory()->create([
            'user_id' => $user1->id,
            'message' => json_encode(['message' =>  'footest']),
        ]);
        $notification2 = UserNotification::factory()->create([
            'user_id' => $user2->id,
            'message' => json_encode(['message' =>  'bartest']),
        ]);

        // User 1 cannot mark user2 notification
        $this->actingAs($user1)
            ->post(config('routes.notifications') . '/' . $notification2->id . '/markRead')
            ->assertStatus(403);

        // User 2 cannot mark user1 notification
        $this->actingAs($user2)
            ->post(config('routes.notifications') . '/' . $notification1->id . '/markRead')
            ->assertStatus(403);

        // Users can mark their own notifications
        $this->actingAs($user1)
            ->post(config('routes.notifications') . '/' . $notification1->id . '/markRead')
            ->assertRedirect(config('routes.notifications'))
        ;
        $this->actingAs($user2)
            ->get(config('routes.notifications'))
            ->assertStatus(200)
            ->assertDontSeeText('footest');

        $this->actingAs($user2)
            ->get(config('routes.notifications'))
            ->assertStatus(200)
            ->assertSeeText('bartest');
    }
}
