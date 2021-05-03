<?php

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\AdminsOnly;
use App\Http\Middleware\FeatureFlag;
use App\Models\User;
use App\Services\FeatureFlagging\FeatureFlaggingServiceInterface;
use Illuminate\Http\Request;
use Mockery;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class FeatureFlagTest extends TestCase
{
    public function testNotEnabled()
    {
        $request = new Request();
        $next = function (Request $request) {
        };

        $this->expectException(HttpException::class);

        $mockService = Mockery::mock(FeatureFlaggingServiceInterface::class);
        $mockService->shouldReceive('isEnabled')->andReturnFalse();

        $middleware = new FeatureFlag($mockService);
        $middleware->handle($request, $next);
    }

    public function testIsEnabled()
    {
        $called = false;

        $request = new Request();
        $next = function (Request $request) use (&$called) {
            $called = true;
        };

        $mockService = Mockery::mock(FeatureFlaggingServiceInterface::class);
        $mockService->shouldReceive('isEnabled')->andReturnTrue();

        $middleware = new FeatureFlag($mockService);
        $middleware->handle($request, $next);

        $this->assertTrue($called);
    }
}
