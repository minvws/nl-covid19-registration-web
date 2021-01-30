<?php

namespace Tests\Unit;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SodiumException;
use Tests\TestCase;

/**
 * Class UserTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Assert the User can have UserNotifications.
     */
    public function testUserUserNotificationsRelationship(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->assertEmpty($user->userNotifications);
        /** @var UserNotification $notification */
        $notification = UserNotification::factory()->create(['user_id' => $user->id]);
        /** @var User $user */
        $user = User::find($user->id);
        $this->assertCount(1, $user->userNotifications);
        $this->assertInstanceOf(Collection::class, $user->userNotifications);
        $this->assertInstanceOf(UserNotification::class, $user->userNotifications->first());
        /** @var UserNotification $userUserNotification */
        $userUserNotification = $user->userNotifications->first();
        $this->assertEquals($notification->id, $userUserNotification->id);
        UserNotification::factory()->create(['user_id' => $user->id]);
        /** @var User $user */
        $user = User::find($user->id);
        $this->assertCount(2, $user->userNotifications);
    }

    /**
     * Assert the User name is not stored in plain text.
     * @throws SodiumException
     */
    public function testUserNameEncrypted(): void
    {
        $user = User::factory()->create([
            'name' => 'Anne Jan Brouwer'
        ]);
        /**
         * Get fresh from database
         * @var User $user
         */
        $user = User::find($user->id);
        $this->assertEquals('Anne Jan Brouwer', $user->name);
        $this->assertNotEquals('Anne Jan Brouwer', $user->getOriginal('name'));
        $this->assertEquals('Anne Jan Brouwer', $this->decrypt($user->getOriginal('name')));
    }

    /**
     * Make sure email is always lowercase
     */
    public function testEmailAlwaysLowercase(): void
    {
        /** @var User $user */
        $user = User::factory()->create(['email' => 'Brouwer@AnneJan.com']);
        $this->assertEquals('brouwer@annejan.com', $user->email);
    }
}
