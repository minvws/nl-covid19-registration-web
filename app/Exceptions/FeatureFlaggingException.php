<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

final class FeatureFlaggingException extends Exception
{
    public static function forInvalidConfiguration(string $message = 'Configuration invalid.'): self
    {
        return new static($message);
    }
}
