<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Services\UziPilot\UziPilotLoa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class UziPilotLoaException extends AccessDeniedHttpException
{
    public function __construct(
        protected ?UziPilotLoa $currentLoa,
        protected ?UziPilotLoa $expectedLoa
    ) {
        parent::__construct();
    }

    /**
     * Report the exception.
     *
     * @return bool|null
     */
    public function report(): ?bool
    {
        return true;
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  Request  $request
     * @return Response
     */
    public function render(Request $request)
    {
        return response()
            ->view('errors.uzi-loa-required', [
                'currentLoa' => $this->currentLoa,
                'expectedLoa' => $this->expectedLoa,
            ], 403);
    }
}
