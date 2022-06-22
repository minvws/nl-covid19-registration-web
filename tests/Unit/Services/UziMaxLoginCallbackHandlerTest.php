<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\UziMax\UziMaxLoginCallbackHandler;
use App\Services\UziMax\UziUser;
use MinVWS\PUZI\Laravel\Exceptions\UziException;
use Tests\TestCase;

/**
 * Class UziMaxLoginCallbackHandlerTest.
 *
 * @author rick@rl-webdiensten.nl
 */
class UziMaxLoginCallbackHandlerTest extends TestCase
{
    public function testUziNumberMayNotBeEmpty(): void
    {
        $this->expectException(UziException::class);
        $this->expectExceptionMessage('User does not have an valid uziNumber');

        $uziUser = new UziUser(
            requestId: 'test',
            iss: '1',
            exp: 2,
            nbf: 3,
            uraNumber: "",
            uziNumber: "",
            roleCodes: [],
        );

        $uziLoginCallbackHandler = new UziMaxLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziUser);
    }
}
