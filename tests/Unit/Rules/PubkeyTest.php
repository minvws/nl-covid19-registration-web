<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Rules\Pubkey;
use Tests\TestCase;

class PubkeyTest extends TestCase
{
    public function testPubkey()
    {
        $rule = new Pubkey();
        $this->assertTrue($rule->passes("", config("crypto.frontend_pubkey")));
        $this->assertFalse($rule->passes("", "not-a-key"));
    }
}
