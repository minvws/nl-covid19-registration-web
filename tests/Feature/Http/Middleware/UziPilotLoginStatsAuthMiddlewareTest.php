<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Middleware;

use App\Http\Middleware\Api\UziPilotLoginStatsAuthMiddleware;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Tests\Feature\TestCase;

class UziPilotLoginStatsAuthMiddlewareTest extends TestCase
{
    use WithFaker;

    public function testReturnsNextWhenAuthIsDisabled(): void
    {
        Config::set('login-stats.uzipilot_auth.enabled', false);

        $fakeRequest = new Request();

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    public function testExpectExceptionWhenUserAndPasswordIsNull(): void
    {
        $this->setUziPilotAuth($this->faker->userName(), $this->faker->password());

        $this->expectException(UnauthorizedHttpException::class);

        $fakeRequest = new Request();
        $fakeRequest->headers->set('PHP_AUTH_USER', null);
        $fakeRequest->headers->set('PHP_AUTH_PW', null);

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    public function testExpectExceptionWhenUserIsNull(): void
    {
        $user = $this->faker->userName();
        $password = $this->faker->password();

        $this->setUziPilotAuth($user, $password);

        $this->expectException(UnauthorizedHttpException::class);

        $fakeRequest = new Request();
        $fakeRequest->headers->set('PHP_AUTH_USER', null);
        $fakeRequest->headers->set('PHP_AUTH_PW', $password);

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    public function testExpectExceptionWhenPasswordIsNull(): void
    {
        $user = $this->faker->userName();
        $password = $this->faker->password();

        $this->setUziPilotAuth($user, $password);

        $this->expectException(UnauthorizedHttpException::class);

        $fakeRequest = new Request();
        $fakeRequest->headers->set('PHP_AUTH_USER', $user);
        $fakeRequest->headers->set('PHP_AUTH_PW', null);

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    public function testExpectExceptionWhenUserIsWrong(): void
    {
        $user = $this->faker->userName();
        $password = $this->faker->password();

        $this->setUziPilotAuth($user, $password);

        $this->expectException(UnauthorizedHttpException::class);

        $fakeRequest = new Request();
        $fakeRequest->headers->set('PHP_AUTH_USER', $this->faker->userName());
        $fakeRequest->headers->set('PHP_AUTH_PW', $password);

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    public function testExpectCallableIsRunWhenUserAndPasswordAreCorrect(): void
    {
        $user = $this->faker->userName();
        $password = $this->faker->password();

        $this->setUziPilotAuth($user, $password);

        $fakeRequest = new Request();
        $fakeRequest->headers->set('PHP_AUTH_USER', $user);
        $fakeRequest->headers->set('PHP_AUTH_PW', $password);

        $middleware = new UziPilotLoginStatsAuthMiddleware();
        $middleware->handle($fakeRequest, $this->createCallable($fakeRequest));
    }

    protected function createCallable($expectedArgument): callable
    {
        return function ($request) use ($expectedArgument) {
            self::assertSame($expectedArgument, $request);

            return new JsonResponse();
        };
    }

    protected function setUziPilotAuth(?string $user = null, ?string $password = null): void
    {
        Config::set('login-stats.uzipilot_auth.enabled', true);
        Config::set('login-stats.uzipilot_auth.user', $user);
        Config::set('login-stats.uzipilot_auth.password', Hash::make($password));
    }
}
