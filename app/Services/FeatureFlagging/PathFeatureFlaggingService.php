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
    private $flags;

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

    public function isEnabled(string $feature): bool
    {
        if ($feature === '') {
            return false;
        }

        if ($this->matchesEnabledFlag($feature)) {
            return true;
        }
        return false;
    }

    private function matchesEnabledFlag(string $path): bool
    {
        # First exact match
        foreach ($this->flags as $flag => $isEnabled) {
            if ($flag === $path) {
                return (bool) $isEnabled;
            }
        }

        # Then by wildcard
        foreach ($this->flags as $flag => $isEnabled) {
            $pos = strrpos((string)$flag, "*");
            if ($pos && substr((string)$flag, 0, $pos) === substr($path, 0, $pos) && $isEnabled) {
                return true; #Match if a wildcard match matches, defaults to false
            }
        }

        return false;
    }
}
