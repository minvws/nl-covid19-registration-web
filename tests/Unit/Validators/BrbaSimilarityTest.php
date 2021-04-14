<?php

namespace Tests\Unit\Validators;

use App\Models\User;
use App\Validators\BrbaSimilarity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class BrbaSimilarityTest extends TestCase
{
    public function correctProvider()
    {
        return [
            [ 'foobar' ],
            [ 'baz' ],
            [ 'testtest' ],
            [ 'johnniedoedoe' ],
            [ 'johnniedoeei!' ],
        ];
    }

    public function incorrectProvider()
    {
        return [
            [ 'john3' ],
            [ 'j0hn' ],
            [ 'john!' ],
            [ 'johnie' ],
            [ 'johniedoe' ],
            [ 'john doe' ],
        ];
    }

    /**
     * @dataProvider correctProvider
     * @param $value
     */
    public function testSimilarityCorrect($value)
    {
        $rule = new BrbaSimilarity();

        $user = new User();
        $user->email = "john@example.org";
        $user->name = "john doe";
        Auth::shouldReceive('user')->andReturn($user);

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param $value
     */
    public function testSimilarityIncorrect($value)
    {
        $rule = new BrbaSimilarity();

        $user = new User();
        $user->email = "john@example.org";
        $user->name = "john doe";
        Auth::shouldReceive('user')->andReturn($user);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }
}
