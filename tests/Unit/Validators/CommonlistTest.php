<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Validators\CommonList;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class CommonlistTest extends TestCase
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
        $rule = new CommonList();

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param $value
     */
    public function testNumericsIncorrect($value)
    {
        $rule = new CommonList();

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }
}
