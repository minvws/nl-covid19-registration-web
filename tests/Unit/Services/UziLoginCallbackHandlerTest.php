<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\UziLoginCallbackHandler;
use MinVWS\PUZI\Laravel\Exceptions\UziException;
use Minvws\UziPhpLaravel\UziUser;
use Tests\TestCase;

/**
 * Class UziServiceTest.
 *
 * @author rick@rl-webdiensten.nl
 */
class UziLoginCallbackHandlerTest extends TestCase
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

        $uziLoginCallbackHandler = new UziLoginCallbackHandler();
        $uziLoginCallbackHandler->handleUziLogin($uziUser);
    }
}
