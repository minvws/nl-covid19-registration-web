<?php

namespace Tests\Unit;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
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

    /**
     * Assert the UserNotification message is not stored in plain text.
     */
    public function testUserNotificationMessageEncrypted(): void
    {
        $user = User::factory()->create();
        $notification = UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => 'Test message'
        ]);
        /**
         * Get fresh from database
         * @var UserNotification $notification
         */
        $notification = UserNotification::find($notification->id);
        $this->assertEquals('Test message', $notification->message);
        $this->assertNotEquals('Test message', $notification->getOriginal('message'));
        $this->assertEquals('Test message', Crypt::decrypt($notification->getOriginal('message')));
    }
}
