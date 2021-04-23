<?php

declare(strict_types=1);

namespace App\Services\FeatureFlagging;

use App\Exceptions\FeatureFlaggingException;

/**
 * Class FeatureFlaggingService
 *
 * @package App\Services\FeatureFlagging
 * @author Pauline Vos <info@pauline-vos.nl>
 */
final class PathFeatureFlaggingService implements FeatureFlaggingServiceInterface
{
    private const WILDCARD = '*';
    private const CONFIG_KEY_PATTERN = '/^[a-z-]+((\/\*)|(\/[a-z-]+)|(\/{[a-zA-Z]+}))*$/';

    /**
     * @var string[]
     */
    private array $flags;

    public function __construct(array $flags)
    {
        $this->ensureValidConfiguration($flags);
        $this->flags = $flags;
    }

    /**
     * @throws FeatureFlaggingException
     */
    private function ensureValidConfiguration(array $flags): void
    {
        foreach ($flags as $key => $value) {
            if (!is_bool($value)) {
                throw FeatureFlaggingException::forInvalidConfiguration(
                    sprintf('Feature flag value for key [%s] must be boolean.', $key)
                );
            }

            if (preg_match(self::CONFIG_KEY_PATTERN, (string) $key) < 1) {
                throw FeatureFlaggingException::forInvalidConfiguration(
                    sprintf('Invalid string value for feature flag key [%s].', $key)
                );
            };
        }
    }

    public function isEnabled(string $path): bool
    {
        if ($path === '') {
            return false;
        }

        if ($this->matchesEnabledFlag($path)) {
            return true;
        }

        $exploded = explode('/', $path);
        array_pop($exploded);
        return $this->isEnabled(implode('/', $exploded));
    }

    private function matchesEnabledFlag(string $path): bool
    {
        $wildcard = sprintf('%s/%s', $path, self::WILDCARD);

        foreach ($this->flags as $flag => $isEnabled) {
            if ($flag === $wildcard || $flag === $path) {
                return (bool) $isEnabled;
            }
        }

        return false;
    }
}
