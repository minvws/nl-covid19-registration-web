<?php

namespace Tests\Feature;

use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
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

    /**
     * See if we have livewire component.
     *
     * @return void
     */
    public function testNotificationLivewire()
    {
        $user = $this->setupUser();
        UserNotification::factory()->create([
            'user_id' => $user->id
        ]);
        $this->actingAs($user)
            ->get(config('routes.notifications'))
            ->assertSeeLivewire('notification-resolved-form');
    }

    // TODO more tests on livewire stuff
}
