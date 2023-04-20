<?php

declare(strict_types=1);

namespace App\Services\AgbService;

class MockProvider implements ProviderInterface
{
    public function fetch(string $code): ?Result
    {
        return match ($code) {
            "20000001" => new Result(
                $code,
                Result::TYPE_BRANCH,
                [
                    'name' => 'Test',
                    'address' => 'Test',
                    'postal_code' => '1234AB',
                    'city' => 'Test',
                    'phone' => '0123456789',
                    'email' => 'test@example.org',
                ],
                true,
            ),
            "20000002" => new Result(
                $code,
                Result::TYPE_BRANCH,
                [
                    'name' => 'Test',
                    'address' => 'Test',
                    'postal_code' => '1234AB',
                    'city' => 'Test',
                    'phone' => '0123456789',
                    'email' => 'test@example.org',
                ],
                false,
            ),
            "20000003" => new Result(
                $code,
                Result::TYPE_CARETAKER,
                [
                    'name' => 'Test',
                    'address' => 'Test',
                    'postal_code' => '1234AB',
                    'city' => 'Test',
                    'phone' => '0123456789',
                    'email' => 'test@example.org',
                ],
                false,
            ),
            "20000004" => new Result(
                $code,
                Result::TYPE_COMPANY,
                [
                    'name' => 'Test',
                    'address' => 'Test',
                    'postal_code' => '1234AB',
                    'city' => 'Test',
                    'phone' => '0123456789',
                    'email' => 'test@example.org',
                ],
                false,
            ),
            default => null,
        };
    }
}
