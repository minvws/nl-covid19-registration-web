<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\Active;
use App\Models\User;
use Illuminate\Http\Request;
use MinVWS\Logging\Laravel\LogService;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ActiveTest extends TestCase
{
    public function testAccessDenied()
    {
        $request = new Request();
        $next = function (Request $request) {
        };

        $this->expectException(HttpException::class);

        $middleware = new Active(new LogService());
        $middleware->handle($request, $next);
    }

    public function testInactiveUser()
    {
        $user = new User();
        $user->active = false;
        $this->be($user);

        $request = new Request();
        $next = function (Request $request) {
        };

        $this->expectException(HttpException::class);

        $middleware = new Active(new LogService());
        $middleware->handle($request, $next);
    }

    public function testActiveUser()
    {
        $user = new User();
        $user->active = true;
        $this->be($user);

        $called = false;

        $request = new Request();
        $next = function (Request $request) use (&$called) {
            $called = true;
        };

        $middleware = new Active(new LogService());
        $middleware->handle($request, $next);

        $this->assertTrue($called);
    }
}
