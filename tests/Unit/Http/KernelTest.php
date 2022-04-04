<?php

declare(strict_types=1);

namespace Tests\Unit\Http;

use App\Http\Kernel;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class KernelTest extends TestCase
{
    use CreatesApplication;

    public function testVersionDoesNotExists()
    {
        $app = $this->createApplication();

        @unlink(public_path("/version.json"));
        $this->assertStringContainsString("Undefined", Kernel::applicationVersion());

        file_put_contents(public_path("/version.json"), "incorrectjson{{{{%%&&&---");
        $this->assertEquals("Unknown", Kernel::applicationVersion());

        file_put_contents(public_path("/version.json"), "{}");
        $this->assertEquals("Unknown", Kernel::applicationVersion());

        file_put_contents(public_path("/version.json"), '{"version": "1.2.3"}');
        $this->assertEquals("1.2.3", Kernel::applicationVersion());
    }
}
