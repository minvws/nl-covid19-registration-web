<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\GeneralNotification;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GeneralNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test mark resolved single message
     *
     * @return void
     */
    public function testMarkReadSingleMessage()
    {
        // Setup message
        $user = $this->setupUser();
        $notification = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        // Test the post request
        $response = $this->post('/general-notifications/markRead', [
            "resolvedIds" => json_encode([$notification->id])
        ]);

        // Make sure that the 204 redirect is correct
        $response->assertStatus(204);

        // Test if the notification has been read
        $userReadNotification = $notification->users()->where('id', $user->id)->exists();
        $this->assertTrue($userReadNotification);
    }

    /**
     * Test mark read multiple notifications
     *
     * @return void
     */
    public function testMarkReadMultipleNotifications()
    {
        // Setup some messages
        $user = $this->setupUser();
        $notifications = [];
        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        $notifications[] = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => User::factory()->create()->id,
        ]);

        // Test the post request
        $response = $this->post('/general-notifications/markRead', [
            "resolvedIds" => json_encode(collect($notifications)->map->id->toArray()),
        ]);

        // Make sure that the 204 redirect is correct
        $response->assertStatus(204);

        foreach ($notifications as $notification) {
            // Test if the notification has been read
            $userReadNotification = $notification->users()->where('id', $user->id)->exists();
            $this->assertTrue($userReadNotification);
        }
    }
}
