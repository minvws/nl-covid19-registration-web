<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;
use Throwable;

final class InspectionRequestCreationException extends Exception
{
    private const MESSAGE = 'Could not create inspection request';

    private function __construct(string $message = null, Throwable $prev = null)
    {
        parent::__construct($message ?? self::MESSAGE, 0, $prev);
    }

    public static function notLoggedIn(): self
    {
        return new static(sprintf('%s: not logged in.', self::MESSAGE));
    }

    public static function fromPrevious(Throwable $prev): self
    {
        return new static(
            sprintf('%s: %s', self::MESSAGE, $prev->getMessage()),
            $prev
        );
    }
}
