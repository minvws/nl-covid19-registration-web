<?php

namespace Tests\Feature;

use App\Models\Organisation;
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
     * Assert that the user can only mark their own or same organisation notifications as resolved
     */
    public function testUserCanOnlyResolveOwnOrganisationNotifications(): void
    {
        $sameOrganisation = Organisation::factory()->create();

        $user = $this->setupUser();
        $user->organisation()->associate($sameOrganisation);

        $sameOrganisationUser = User::factory()->create();
        $sameOrganisationUser->organisation()->associate($sameOrganisation);
        $sameOrganisationUser->save();

        $differentOrganisation = Organisation::factory()->create();

        $differentOrganisationUser = User::factory()->create();
        $differentOrganisationUser->created_by = null;
        $differentOrganisationUser->organisation()->associate($differentOrganisation);
        $differentOrganisationUser->save();

        $notification1 = UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => json_encode(['message' =>  'footest']),
        ]);
        $notification2 = UserNotification::factory()->create([
            'user_id' => $sameOrganisationUser->id,
            'message' => json_encode(['message' =>  'bartest']),
        ]);
        $notification3 = UserNotification::factory()->create([
            'user_id' => $differentOrganisationUser->id,
            'message' => json_encode(['message' =>  'foofootest']),
        ]);

        // User cannot mark differentOrganisationUser notification
        $this->actingAs($user)
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification3->id])
            ])
            ->assertStatus(403);

        // User can mark sameOrganisationUser notification
        $this->actingAs($user)
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification2->id])
            ])
            ->assertRedirect(config('routes.notifications'));

        // Users can mark their own notifications
        $this->actingAs($user)
            ->post(config('routes.notifications') . '/markResolved', [
                "resolvedIds" => json_encode([$notification1->id])
            ])
            ->assertRedirect(config('routes.notifications'));
    }

    public function testFetchNotifications()
    {
        $user = $this->setupUser();
        UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => json_encode(['note' =>  'This is a required field']),
        ]);

        UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => json_encode(['surname' => 'BSN: Failed because name is not identical or fuzzy matching.']),
        ]);

        // Javascript client side code makes a new keypair to encrypt the notifications against
        // Sending the new created public key as hex header
        $keypair = sodium_crypto_box_keypair();
        $response = $this->actingAs($user)->get(config("routes.notifications") . '/fetch', [
            "X-PUBKEY" => sodium_bin2hex(sodium_crypto_box_publickey($keypair)),
        ]);
        $response->assertStatus(200);

        // Get the actual content from the response
        $content = json_decode($response->getContent(), true);
        $results = $content["notifications"];
        $this->assertCount(2, $results);

        // Decrypt the message from the first notification
        $decryptedMessage = sodium_crypto_box_seal_open(
            sodium_hex2bin($results[0]["message"]),
            $keypair
        );

        // Note: UserNotification::getLocalizedEncryptedMessage does translate the key of the message
        $this->assertEquals(json_encode(['Notitie' =>  'This is a required field']), $decryptedMessage);

        // Decrypt the message from the first notification
        $decryptedMessage = sodium_crypto_box_seal_open(
            sodium_hex2bin($results[1]["message"]),
            $keypair
        );

        $this->assertEquals(
            json_encode([
                'Achternaam / Geboortenaam' =>  'BSN: Failed because name is not identical or fuzzy matching.'
            ]),
            $decryptedMessage
        );
    }
}
