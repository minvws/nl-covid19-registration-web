<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Exceptions\UziPilotAuthException;
use App\Services\UziPilot\UziPilotLoginCallbackHandler;
use App\Services\UziPilot\UziPilotResponse;
use Tests\TestCase;

/**
 * Class UziMaxLoginCallbackHandlerTest.
 *
 * @author rick@rl-webdiensten.nl
 */
class UziPilotLoginCallbackHandlerTest extends TestCase
{
    public function testUziNumberMayNotBeEmpty(): void
    {
        $this->expectException(UziPilotAuthException::class);
        $this->expectExceptionMessage('User does not have an valid UZI number');

        $uziUser = new UziPilotResponse(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "",
            roleCodes: [],
        );

        $uziLoginCallbackHandler = new UziPilotLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziUser);
    }
}
