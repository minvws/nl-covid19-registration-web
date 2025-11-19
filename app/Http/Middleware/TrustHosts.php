<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\TrustHosts as BaseTrustHosts;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Exception\SuspiciousOperationException;

class TrustHosts extends BaseTrustHosts
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, $next): mixed
    {
        if ($this->shouldSpecifyTrustedHosts()) {
            $this->isInTrustedList($request->getHost());
            Request::setTrustedHosts($this->hosts());
        }

        return $next($request);
    }

    /**
     * Get the host patterns that should be trusted.
     *
     * @return array
     */
    public function hosts(): array
    {
        $trustedHosts = config('app.trusted_hosts', []);

        return array_filter($trustedHosts);
    }

/**
 * Determines if the given host is in the trusted list.
 *
 * This method checks if the provided host matches the application's
 * primary domain or is within the configured list of trusted hosts.
 * It allows all hosts when the application environment is not 'production'
 * or 'staging'. If the host is not trusted, a SuspiciousOperationException
 * is thrown.
 *
 * @param string $host The host to be checked.
 * @return bool True if the host is trusted, otherwise an exception is thrown.
 * @throws SuspiciousOperationException If the host is not trusted.
 */
    protected function isInTrustedList(string $host): bool
    {
        if (!$this->app->environment(['production', 'staging'])) {
            return true;
        }

        /** @var string $appUrl */
        $appUrl = env('APP_URL', '');
        $domain = parse_url($appUrl, PHP_URL_HOST);
        if (!empty($domain) && $domain === $host) {
            return true;
        }

        if (in_array($host, $this->hosts())) {
            return true;
        }
        throw new SuspiciousOperationException(sprintf('Untrusted Host "%s".', $host));
    }
}
