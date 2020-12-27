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
            ->assertRedirect(config('routes.vaccinations').'/create');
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
            ->assertRedirect(config('routes.vaccinations').'/create');
    }
}
