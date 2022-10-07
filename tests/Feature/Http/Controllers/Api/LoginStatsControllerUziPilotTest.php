<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\LoginActivity;

class LoginStatsControllerUziPilotTest extends LoginStatsControllerTestCase
{
    protected bool $statsEnabled = true;
    protected bool $uziPilotStatsEnabled = true;
    protected bool $uziPilotStatsAuthEnabled = false;

    public function testUziPilotLoginStatsEndpointWorksWithEmptyResult(): void
    {
        $response = $this->get(route('api.uzipilot-login-stats'));
        $response->assertJson([]);
        $response->assertStatus(200);
    }

    public function testUziPilotLoginStatsIncrementAfterLogin(): void
    {
        $user = $this->setupUser([
            'email' => '123456789@uzi.pas',
        ]);

        LoginActivity::createForUser($user, LoginActivity::FROM_USERNAME_PASSWORD);

        $response = $this->get(route('api.uzipilot-login-stats'));
        $response->assertJson([]);
        $response->assertStatus(200);

        LoginActivity::createForUser($user, LoginActivity::FROM_UZIPILOT_DIGID);

        $response = $this->get(route('api.uzipilot-login-stats'));
        $response->assertJson([
            '123456789' => 1,
        ]);
        $response->assertStatus(200);

        $user2 = $this->setupUser([
            'email' => '234567891@uzi.pas',
        ]);

        LoginActivity::createForUser($user2, LoginActivity::FROM_UZIPILOT_DIGID);

        $response = $this->get(route('api.uzipilot-login-stats'));
        $response->assertJson([
            '123456789' => 1,
            '234567891' => 1,
        ]);
        $response->assertStatus(200);

        LoginActivity::createForUser($user2, LoginActivity::FROM_UZIPILOT_DIGID);

        $response = $this->get(route('api.uzipilot-login-stats'));
        $response->assertJson([
            '123456789' => 1,
            '234567891' => 2,
        ]);
        $response->assertStatus(200);
    }
}
