<?php

declare(strict_types=1);

namespace Tests\Unit\Functions;

use App\Dto\Contact;
use App\Services\Signup\DtoContactOtpService;
use Tests\TestCase;

class OtpTest extends TestCase
{
    public function testOTPcodes(): void
    {
        $otpService = app(DtoContactOtpService::class);

        $contact1 = new Contact("john", "medic");
        $contact2 = new Contact("jane", "surgeon");
        $contact3 = new Contact("not", "exist");
        $this->assertEmpty($otpService->getOtpCode($contact1->getId()));

        $otpService->storeOtpCode($contact1, "test1");
        $otpService->storeOtpCode($contact2, "test2");

        $this->assertEquals('test1', $otpService->getOtpCode($contact1->getId()));
        $this->assertEquals('test2', $otpService->getOtpCode($contact2->getId()));
        $this->assertEquals('', $otpService->getOtpCode($contact3->getId()));
    }
}
