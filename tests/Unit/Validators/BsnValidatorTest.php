<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Validators\BsnValidator;
use Tests\TestCase;

class BsnValidatorTest extends TestCase
{
    public function bsnProvider(): array
    {
        return [
            [156543618, true],
            ['156543618', true],
            ['610941537', true],
            ['308727058', true],
            ['00000000', true],
            ['0000', false],
            ['000000000', true],
            ['0', false],
            [0, false],
            ['000000024', true],
            ['000000023', false],
            ['', false],
            ['1234', false],
            ['foobar', false],
            [new \StdClass(), false],
        ];
    }

    /**
     * @dataProvider bsnProvider
     * @param mixed $bsn
     * @param bool $correct
     */
    public function testValidator(mixed $bsn, bool $correct): void
    {
        $validator = new BsnValidator();

        $res = $validator->checkBsn(null, $bsn, null, null);
        $this->assertEquals($correct, $res);
    }
}
