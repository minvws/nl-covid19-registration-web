<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\UserNotification;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use SodiumException;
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
     * @throws SodiumException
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
        $this->assertEquals('Test message', $this->decrypt($notification->getOriginal('message')));
    }


    /**
     * Assert the UserNotification message breaks on key rollover.
     * @throws Exception
     */
    public function testUserNotificationMessageBroken(): void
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
        Config::set('crypto.local_key', random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES));
        $this->expectException(DecryptException::class);
        $this->assertEquals('Test message', $notification->message);
    }
}
