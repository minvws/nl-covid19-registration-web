<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Middleware;

use Symfony\Component\HttpFoundation\Exception\SuspiciousOperationException;
use Tests\CreatesApplication;
use App\Http\Middleware\TrustHosts;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PHPUnit\Framework\TestCase;

class TrustHostsTest extends TestCase
{
    use CreatesApplication;

    /**
     * Sets up the test environment before each test method.
     *
     * This method is called before each test. It initializes the application
     * instance to be used during the tests.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->app = $this->createApplication();
        $this->app['env'] = 'production';
        $this->app['config']->set('app.trusted_hosts', ['brba.test','localhost']);
    }

    /**
     * Tests that the application environment is set to production.
     *
     * This test verifies that the application is running in the 'production'
     * environment by asserting that the environment value is 'production'.
     */
    public function testEnvironmentIsProduction()
    {
        $this->assertSame('production', $this->app->environment());
    }

    /**
     * Tests that the handle() method is called when no trusted hosts are
     * specified.
     *
     * This test ensures that the `TrustHosts` middleware calls the
     * `handle()` method when the `app.trusted_hosts` configuration
     * option is not specified.
     */
    public function testHandleRequestCalledWhenTrustedHostsNotSpecified()
    {
        $middleware = new TrustHosts($this->app);
        $request = new Request();
        $next = function ($request) {
            return new Response();
        };
        $this->expectException(SuspiciousOperationException::class);
        $middleware->handle($request, $next);
    }

    /**
     * Tests that a request with a trusted host is allowed.
     *
     * This test ensures that the `TrustHosts` middleware processes a request
     * without exceptions when the `Host` header matches one of the trusted
     * hosts configured in `app.trusted_hosts`.
     */
    public function testHandleRequestWithTrustedHost(): void
    {
        $middleware = new TrustHosts($this->app);
        $request = new Request();
        $request->headers->set('Host', 'brba.test');
        $next = function ($request) {
            return new Response();
        };
        $response = $middleware->handle($request, $next);
        $this->assertInstanceOf(Response::class, $response);
    }

    /**
     * Tests that a request with an untrusted host is rejected.
     *
     * This test ensures that the `TrustHosts` middleware rejects a request with
     * an untrusted host, even if the `app.trusted_hosts` configuration
     * option is set.
     */
    public function testHandleRequestWithUntrustedHost(): void
    {
        $middleware = new TrustHosts($this->app);
        $request = new Request();
        $request->headers->set('Host', 'not-trusted.com');
        $next = function ($request) {
            return new Response();
        };

        $this->expectException(SuspiciousOperationException::class);
        $middleware->handle($request, $next);
    }

    /**
     * Tests that a request with a `Host` header containing a subdomain not
     * listed in the trusted hosts configuration is rejected.
     *
     * This test ensures that the `TrustHosts` middleware rejects a request with
     * a `Host` header that contains a subdomain that is not listed in the
     * `app.trusted_hosts` configuration variable.
     */
    public function testHandleRequestWithUntrustedSubdomainAsHost()
    {
        $middleware = new TrustHosts($this->app);
        $request = new Request();
        $request->headers->set('Host', 'web1234.acc.brba.test');
        $next = function ($request) {
            return new Response();
        };

        $this->expectException(SuspiciousOperationException::class);
        $middleware->handle($request, $next);
    }

    /**
     * Tests that a request with an empty `Host` header is rejected.
     *
     * This test ensures that the `TrustHosts` middleware rejects a request with
     * an empty `Host` header, even if the `app.trusted_hosts` configuration
     * option is set.
     */
    public function testHandleRequestWithEmptyHost()
    {
        $middleware = new TrustHosts($this->app);
        $request = new Request();
        $request->headers->set('Host', '');
        $next = function ($request) {
            return new Response();
        };

        $this->expectException(SuspiciousOperationException::class);
        $middleware->handle($request, $next);
    }

    /**
     * Tests that the hosts() method returns the configured trusted hosts.
     *
     * This test sets a list of trusted hosts in the configuration and ensures
     * that the hosts() method of the TrustHosts middleware returns the same
     * list.
     */
    public function testHostsReturnsConfiguredTrustedHosts()
    {
        $middleware = new TrustHosts($this->app);
        $this->assertEquals($this->app['config']->get('app.trusted_hosts'), $middleware->hosts());
    }

    /**
     * Tests that the hosts() method returns an empty array when no trusted hosts
     * are configured.
     */
    public function testHostsReturnsEmptyArrayWhenNoTrustedHostsConfigured()
    {
        $this->app['config']->set('app.trusted_hosts', []);
        $middleware = new TrustHosts($this->app);
        $this->assertEquals([], $middleware->hosts());
    }
}
