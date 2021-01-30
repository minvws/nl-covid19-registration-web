<?php

namespace Tests\Unit\Services;

use App\Services\HorseBatteryService;
use Tests\TestCase;

/**
 * Class HorseBatteryServiceTest.
 */
class HorseBatteryServiceTest extends TestCase
{

    /**
     * Assert the UserNotification is targeted at a User.
     */
    public function testGeneration(): void
    {
        $service = new HorseBatteryService(resource_path('lang/' . config('app.locale') . '/wordlist.txt'));

        for ($i = 0; $i != 100; $i++) {
            $pwd = $service->generate($i);
            // Remove all lowercases, so we have a count of how many words we concatenated
            $c = preg_replace("/[a-z]/", "", $pwd);
            $this->assertEquals($i, strlen($c));
        }
    }
}
