<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\AdminsOnly;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AdminsOnlyTest extends TestCase
{
    public function testAccessDenied()
    {
        $request = new Request();
        $next = function (Request $request) {
        };

        $this->expectException(HttpException::class);

        $middleware = new AdminsOnly();
        $middleware->handle($request, $next);
    }

    public function testRegularUser()
    {
        $user = new User();
        $user->is_admin = false;
        $this->be($user);

        $request = new Request();
        $next = function (Request $request) {
        };

        $this->expectException(HttpException::class);

        $middleware = new AdminsOnly();
        $middleware->handle($request, $next);
    }

    public function testAdminUser()
    {
        $user = new User();
        $user->is_admin = true;
        $this->be($user);

        $called = false;

        $request = new Request();
        $next = function (Request $request) use (&$called) {
            $called = true;
        };

        $middleware = new AdminsOnly();
        $middleware->handle($request, $next);

        $this->assertTrue($called);
    }
}
