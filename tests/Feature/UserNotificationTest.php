<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserNotification;
use Carbon\Carbon;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the view
     *
     * @return void
     */
    public function testExample()
    {
        $user = $this->setupUser();

        UserNotification::create([
            'user_id' => $user->id,
            'message' => '{ "note": "This is not correct" } ',
            'registered_at' => Carbon::now()
        ]);

        $response = $this->get('/notifications');
        $response->assertStatus(200);
    }

    /**
     * Test mark resolved single message
     *
     * @return void
     */
    public function testMarkResolvedSingleMessage()
    {
        // Setup message
        $user = $this->setupUser();
        $notification = UserNotification::create([
            'user_id' => $user->id,
            'message' => '{ "note": "This is not correct" } ',
            'registered_at' => Carbon::now()
        ]);

        // Test the post request
        $response = $this->post('/notifications/markResolved', [
            "resolvedIds" => json_encode([$notification->id])
        ]);

        // Make sure that the 302 redirect is correct
        $this->assertEquals(route("notifications.index"), $response->getTargetUrl());
        $response->assertStatus(302);

        // Test if the message has been resolved
        $resolvedStatus = UserNotification::find($notification->id)->resolved_at;
        $this->assertNotNull($resolvedStatus);
    }

    /**
     * Test mark resolved multiple messages
     *
     * @return void
     */
    public function testMarkResolvedMultipleMessages()
    {
        // Setup some messages
        $user = $this->setupUser();
        $notifications = [];
        $notifications[] = UserNotification::create([
            'user_id' => $user->id,
            'message' => '{ "note": "This is not correct" } ',
            'registered_at' => Carbon::now()
        ])->id;

        $notifications[] = UserNotification::create([
            'user_id' => $user->id,
            'message' => '{ "note": "This is not correct" } ',
            'registered_at' => Carbon::now()
        ])->id;

        $notifications[] = UserNotification::create([
            'user_id' => $user->id,
            'message' => '{ "note": "This is not correct" } ',
            'registered_at' => Carbon::now()
        ])->id;

        // Test the post request
        $response = $this->post('/notifications/markResolved', [
            "resolvedIds" => json_encode($notifications)
        ]);

        // Make sure that the 302 redirect is correct
        $this->assertEquals(route("notifications.index"), $response->getTargetUrl());
        $response->assertStatus(302);

        foreach ($notifications as $notification) {
            // Test if every message has been resolved
            $resolvedStatus = UserNotification::find($notification)->resolved_at;
            $this->assertNotNull($resolvedStatus);
        }
    }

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

        $user = $this->setupUser();
        $this->actingAs($user)
            ->get(config('routes.notifications'))
            ->assertRedirect(config('routes.vaccinations') . '/create');
    }

    /**
     * Assert that the user can only mark their own notifications as resolved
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
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification2->id])
            ])
            ->assertStatus(403);

        // User 2 cannot mark user1 notification
        $this->actingAs($user2)
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification1->id])
            ])
            ->assertStatus(403);

        // Users can mark their own notifications
        $this->actingAs($user1)
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification1->id])
            ])
            ->assertRedirect(config('routes.notifications'));
    }
}
