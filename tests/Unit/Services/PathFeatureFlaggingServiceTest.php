<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Exceptions\FeatureFlaggingException;
use App\Services\FeatureFlagging\PathFeatureFlaggingService;
use PHPUnit\Framework\TestCase;

final class PathFeatureFlaggingServiceTest extends TestCase
{
    private const FLAGS = [
        'users/*' => false,
        'users/{id}/*' => true,
        'vaccinations/create' => true,
        'inspection-requests/store' => true,
        'notifications/*' => true,
    ];

    /**
     * @test
     * @dataProvider invalidConfigurationDataProvider
     */
    public function failsWithInvalidConfiguration(array $flags): void
    {
        self::expectException(FeatureFlaggingException::class);
        new PathFeatureFlaggingService($flags);
    }

    /**
     * @test
     * @dataProvider isPathEnabledProvider
     */
    public function isPathEnabled(string $path, bool $isEnabled): void
    {
        $service = new PathFeatureFlaggingService(self::FLAGS);

        self::assertEquals($isEnabled, $service->isEnabled($path));
    }

    public function invalidConfigurationDataProvider(): array
    {
        return [
            'Invalid wildcard pattern' => [
                [
                    'heheheh/!' => true,
                    'this/one/is/okay' => true,
                ]
            ],
            'Invalid path' => [
                [
                    'this/one/is/okay' => true,
                    '/cool/but/wrong/path/*' => true,
                ]
            ],
            'Just... what?' => [
                [
                    '.@34#%!@$@#R$@##G',
                    'this/one/is/okay' => true,
                ]
            ],
            'Non-boolean value' => [
                ['this/one/is/okay' => 'true']
            ],
        ];
    }

    public function isPathEnabledProvider(): array
    {
        return [
            'Matches absolute and enabled' => ['vaccinations/create', true],
            'Matches wildcard at root' => ['users', false],
            'Nested wildcard match overrides root' => ['users/{id}/edit', true],
            'Matches wildcard nested' => ['notifications/fetch', true],
            'No match defaults to not enabled' => ['inspection-requests', false],
        ];
    }
}
