<?php

declare(strict_types=1);

namespace Tests\Feature\Http;

use App\Http\Kernel;
use Tests\CreatesApplication;
use Tests\Feature\TestCase;

class KernelTest extends TestCase
{
    use CreatesApplication;

    public function testVersionDoesNotExists(): void
    {
        if (!is_writable(public_path())) {
            $this->markTestSkipped('Public path is not writeable');
        }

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
