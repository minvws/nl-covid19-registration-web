<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Signup;

use App\Services\Signup\HmacService;
use Tests\TestCase;

class HmacServiceTest extends TestCase
{
    public function testGenerateHmac()
    {
        $service = new HmacService('secret_hmac_key');

        $hmac = $service->generateHmac("foobar");
        $this->assertEquals("f9115fcac9ae1e579b1e3fc4f3c321f77b10bdcdc59fd925b726fc30289ea104", $hmac);

        $this->assertTrue($service->verifyHmac("foobar", $hmac));
        $this->assertFalse($service->verifyHmac("something_else", $hmac));
    }
}
