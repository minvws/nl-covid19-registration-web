<?php

declare(strict_types=1);

namespace Tests\Unit\Rules;

use App\Rules\Base64;
use Tests\TestCase;

class Base64Test extends TestCase
{
    public function dataProvider()
    {
        return [
            [ "foo", true ],
            [ "", false ],
            [ "Zm9v", true ],
            [ "Zm9va", false ],
            [ "Zm9x", true ],
            [ "{}{}", false ],
        ];
    }

    /**
     * @dataProvider dataProvider
     * @param string $value
     * @param bool $correct
     */
    public function testBase64(string $value, bool $correct): void
    {
        $rule = new Base64();
        $res = $rule->passes("", $value);
        $this->assertEquals($correct, $res, $value);
    }
}
