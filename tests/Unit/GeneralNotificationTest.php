<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\GeneralNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * Class GeneralNotificationTest.
 *
 * @author rick@rl-webdiensten.nl
 */
class GeneralNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Assert that notification is created.
     */
    public function testGeneralNotificationIsCreated(): void
    {
        $user = User::factory()->create();
        $this->assertDatabaseCount(GeneralNotification::class, 0);

        $notification = GeneralNotification::factory()->create(['created_by' => $user->id]);
        $this->assertDatabaseCount(GeneralNotification::class, 1);

        $firstNotification = GeneralNotification::first();
        $this->assertInstanceOf(GeneralNotification::class, $firstNotification);
        $this->assertEquals($notification->id, $firstNotification->id);

        GeneralNotification::factory()->create(['created_by' => $user->id]);
        $this->assertDatabaseCount(GeneralNotification::class, 2);
    }

    /**
     * Assert the disabled notification is not visible.
     */
    public function testDisabledNotificationIsNotVisible(): void
    {
        $user = User::factory()->create();
        $this->assertDatabaseCount(GeneralNotification::class, 0);

        $notification = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => false,
            'created_by' => $user->id,
        ]);
        $this->assertDatabaseCount(GeneralNotification::class, 1);

        $currentNotifications = GeneralNotification::current()->get();
        $this->assertCount(1, $currentNotifications);
        $this->assertSame($notification->id, $currentNotifications->first()->id);

        $notification = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => false,
            'needs_confirmation' => false,
            'created_by' => $user->id,
        ]);
        $this->assertDatabaseCount(GeneralNotification::class, 2);

        $currentNotifications = GeneralNotification::current()->get();
        $this->assertCount(1, $currentNotifications);
        $this->assertNotSame($notification->id, $currentNotifications->first()->id);
    }

    /**
     * Assert that notifications with specific start_date are visible.
     */
    public function testNotificationWithStartDateIsVisible(): void
    {
        $user = User::factory()->create();

        $currentNotifications = GeneralNotification::current()->get();
        $this->assertDatabaseCount(GeneralNotification::class, 0);
        $this->assertCount(0, $currentNotifications);

        $notification = GeneralNotification::factory()->create([
            'start_date' => Carbon::create(2022, 1, 19, 11, 0),
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => false,
            'created_by' => $user->id,
        ]);
        $this->assertDatabaseCount(GeneralNotification::class, 1);

        $currentNotifications = GeneralNotification::current(Carbon::create(2022, 1, 19, 10, 0))->get();
        $this->assertCount(0, $currentNotifications);

        $currentNotifications = GeneralNotification::current(Carbon::create(2022, 1, 19, 11, 0))->get();
        $this->assertCount(1, $currentNotifications);
        $this->assertSame($notification->id, $currentNotifications->first()->id);

        $notification = GeneralNotification::factory()->create([
            'start_date' => Carbon::create(2022, 1, 19, 12, 0),
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => false,
            'created_by' => $user->id,
        ]);

        $currentNotifications = GeneralNotification::current(Carbon::create(2022, 1, 19, 11, 59))->get();
        $this->assertCount(1, $currentNotifications);
        $this->assertDatabaseCount(GeneralNotification::class, 2);

        $currentNotifications = GeneralNotification::current(Carbon::create(2022, 1, 19, 12, 1))->get();
        $this->assertCount(2, $currentNotifications);
        $this->assertDatabaseCount(GeneralNotification::class, 2);
    }

    /**
     * Assert that notification needs confirmation is created.
     */
    public function testNotificationNeedsConfirmation(): void
    {
        $createdByUser = User::factory()->create();
        $notification = GeneralNotification::factory()->create([
            'start_date' => null,
            'end_date' => null,
            'is_enabled' => true,
            'needs_confirmation' => true,
            'created_by' => $createdByUser->id,
        ]);

        $this->assertDatabaseCount(GeneralNotification::class, 1);

        $loggedInUser = User::factory()->create();
        $this->be($loggedInUser);

        self::assertSame($loggedInUser->id, Auth::id());

        $currentNotifications = GeneralNotification::current()->get();
        $this->assertCount(1, $currentNotifications);

        /** @var GeneralNotification $firstNotification */
        $firstNotification = $currentNotifications->first();
        self::assertTrue($firstNotification->needs_confirmation);
        self::assertFalse($firstNotification->users()->where('id', $loggedInUser->id)->exists());

        $loggedInUser->generalNotifications()->attach($notification->id);
        self::assertTrue($firstNotification->users()->where('id', $loggedInUser->id)->exists());

        $currentNotifications = GeneralNotification::current()->get();
        $this->assertCount(0, $currentNotifications);
    }
}
