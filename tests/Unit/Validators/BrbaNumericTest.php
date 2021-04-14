<?php

namespace Tests\Unit\Validators;

use App\Validators\BrbaNumeric;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class BrbaNumericTest extends TestCase
{
    public function correctProvider()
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

    public function incorrectProvider()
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
     * @param $value
     */
    public function testNumericsCorrect($value)
    {
        $rule = new BrbaNumeric();

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param $value
     */
    public function testNumericsIncorrect($value)
    {
        $rule = new BrbaNumeric();

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }
}
