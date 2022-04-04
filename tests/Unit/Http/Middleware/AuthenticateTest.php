<?php

declare(strict_types=1);

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\Authenticate;
use Illuminate\Contracts\Auth\Factory;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class MockAuthenticate extends Authenticate
{
    public function testRedirectTo($request)
    {
        return $this->redirectTo($request);
    }
}

class AuthenticateTest extends TestCase
{
    public function testRedirection()
    {
        $mock = Mockery::mock(Factory::class);
        $middleware = new MockAuthenticate($mock);

        $request = new Request();
        $this->assertEquals('http://localhost/login', $middleware->testRedirectTo($request));

        $request = new Request();
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        $this->assertNull($middleware->testRedirectTo($request));
    }
}
