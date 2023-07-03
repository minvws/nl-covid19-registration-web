<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Services\UziPilot\UziPilotLoa;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class UziPilotLoaException extends AccessDeniedHttpException
{
    public function __construct(
        protected ?UziPilotLoa $minimumLoa,
        protected ?UziPilotLoa $currentLoa,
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
     * @return Response
     */
    public function render(): Response
    {
        return response()
            ->view('errors.uzi-loa-required', [
                'minimumLoa' => $this->minimumLoa,
                'currentLoa' => $this->currentLoa,
            ], 403);
    }
}
