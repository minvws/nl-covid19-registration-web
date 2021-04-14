<?php

namespace Tests\Unit\Validators;

use App\Validators\BrbaCommonList;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class BrbaCommonlistTest extends TestCase
{
    public function correctProvider()
    {
        return [
            [ 'beheer1235252' ],
            [ 'adsf;ljas;lfjas;ldf' ],
        ];
    }

    public function incorrectProvider()
    {
        return [
            [ 'beheer01' ],
            [ 'beheer!beheer!' ],
            [ 'panasonic1' ],
            [ 'supercalifragilisticexpialidocious' ],
        ];
    }

    /**
     * @dataProvider correctProvider
     * @param $value
     */
    public function testNumericsCorrect($value)
    {
        $rule = new BrbaCommonList();

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param $value
     */
    public function testNumericsIncorrect($value)
    {
        $rule = new BrbaCommonList();

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }
}
