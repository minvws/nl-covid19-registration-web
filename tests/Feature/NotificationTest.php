<?php

namespace Tests\Feature;

use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

/**
 * Class CryptoTest.
 *
 * @author annejan@badge.team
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
            ->assertSeeLivewire('notification-read-form');
    }


}
