<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\LoginActivity;
use Illuminate\Support\Carbon;

class LoginStatsControllerTest extends LoginStatsControllerTestCase
{
    protected bool $statsEnabled = true;

    public function testLoginStatsEndpointWorksWithEmptyResult(): void
    {
        $response = $this->get(route('api.login-stats'));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 0,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 0,
        ]);
        $response->assertStatus(200);
    }

    public function testLoginStatsIncrementAfterLogin(): void
    {
        $user = $this->setupUser();

        LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);

        $response = $this->get(route('api.login-stats'));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 0,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 1,
        ]);
        $response->assertStatus(200);

        LoginActivity::createForUser($user, LoginActivity::FROM_UZIPILOT_DIGID);

        $response = $this->get(route('api.login-stats'));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 1,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 1,
        ]);
        $response->assertStatus(200);
    }

    public function testLoginStatsWithSpecificDates(): void
    {
        $user = $this->setupUser();

        Carbon::setTestNow(Carbon::create(2022, 9, 20, 0, 0, 1, 'Europe/Amsterdam'));
        LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);

        Carbon::setTestNow(Carbon::create(2022, 9, 20, 21, 0, 0, 'Europe/Amsterdam'));
        LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);

        $response = $this->get(route('api.login-stats', ['from' => '2022-09-20', 'to' => '2022-09-21']));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 0,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 2,
        ]);
        $response->assertStatus(200);

        Carbon::setTestNow(Carbon::create(2022, 9, 22, 21, 0, 0, 'Europe/Amsterdam'));
        LoginActivity::createForUser($user, LoginActivity::FROM_UZIPILOT_DIGID);

        $response = $this->get(route('api.login-stats', ['from' => '2022-09-20', 'to' => '2022-09-21']));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 0,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 2,
        ]);
        $response->assertStatus(200);

        Carbon::setTestNow(Carbon::create(2022, 9, 22, 23, 59, 0, 'Europe/Amsterdam'));
        LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);

        $response = $this->get(route('api.login-stats', ['from' => '2022-09-20', 'to' => '2022-09-22']));
        $response->assertJson([
            'uzipas' => 0,
            'uzipilot_digid' => 1,
            'uzipilot_digid_mock' => 0,
            'uzipilot_yivi' => 0,
            'uzipilot_uzipas' => 0,
            'username_password' => 3,
        ]);
        $response->assertStatus(200);
    }
}
