<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\UserCanCreateNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class UserCanCreateNotificationsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test abort if not logged in
     *
     * @return void
     */
    public function testAbortIfNotLoggedIn(): void
    {
        $this->expectException(HttpException::class);

        $request = Request::create('/general-notifications/create', 'GET');

        $middleware = new UserCanCreateNotifications();
        $response = $middleware->handle($request, function () {
            //
        });

        $this->assertEquals($response->getStatusCode(), 403);
    }

    /**
     * Test abort if email not in list
     *
     * @return void
     */
    public function testAbortIfEmailNotInList(): void
    {
        $this->expectException(HttpException::class);

        $user = $this->setupUser();
        $this->actingAs($user);

        $request = Request::create('/general-notifications/create', 'GET');

        $middleware = new UserCanCreateNotifications();
        $response = $middleware->handle($request, function () {
            //
        });

        $this->assertEquals($response->getStatusCode(), 403);
    }

    /**
     * Test successful if email in list
     *
     * @return void
     */
    public function testEmailInList(): void
    {
        $email = 'test@example.nl';

        Config::set('notification.users', [$email]);

        $user = $this->setupUser([
            'email' => $email,
        ]);
        $this->actingAs($user);

        $request = Request::create('/general-notifications/create', 'GET');

        $middleware = new UserCanCreateNotifications();
        $response = $middleware->handle($request, function () {
            return true;
        });

        $this->assertTrue($response);
    }
}
