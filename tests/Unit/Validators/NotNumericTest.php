<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Validators\NotNumeric;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class NotNumericTest extends TestCase
{
    public function correctProvider(): array
    {
        return [
            [ 'foo1' ],
            [ '1 2' ],
            [ '12111a' ],
            [ 'safddsafa' ],
            [ '' ],
            [ '    ' ],
            [ '    1' ],
            [ '1e3' ],
        ];
    }

    public function incorrectProvider(): array
    {
        return [
            [ '11111' ],
            [ '413412' ],
            [ '1' ],
            [ '315151' ],
            [ '99191991' ],
            [ '12' ],
            [ '123565' ],
            [ '0000000000' ],
            [ '103' ],
        ];
    }

    /**
     * @dataProvider correctProvider
     * @param string $value
     */
    public function testNotNumericsCorrect($value): void
    {
        $rule = new NotNumeric();

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param string $value
     */
    public function testNotNumericsIncorrect($value): void
    {
        $rule = new NotNumeric();

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }
}
