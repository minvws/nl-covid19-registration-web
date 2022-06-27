<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class UziPilotAuthException extends AccessDeniedHttpException
{
}
