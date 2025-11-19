<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Api;

use Symfony\Component\Routing\Exception\RouteNotFoundException;

class LoginStatsControllerDisabledTest extends LoginStatsControllerTestCase
{
    protected bool $statsEnabled = false;

    public function testLoginStatsRouteNotFoundException(): void
    {
        $this->withoutExceptionHandling();
        $this->expectException(RouteNotFoundException::class);

        $this->get(route('api.login-stats'));
    }

    public function testLoginStatsDisabled(): void
    {
        $response = $this->get('/api/login-stats');
        $response->assertStatus(404);
    }
}
