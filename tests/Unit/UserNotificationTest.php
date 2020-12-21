<?php

namespace Tests\Unit;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class UserNotificationTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Assert the UserNotification is targeted at a User.
     */
    public function testUserNotificationUserRelationship(): void
    {
        $user = User::factory()->create();
        $notification = UserNotification::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->assertInstanceOf(User::class, $notification->user);
        $this->assertEquals($user->id, $notification->user->id);
    }
}
