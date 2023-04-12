<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Models\User;
use App\Validators\Similarity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class SimilarityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('crypto.database_at_rest_key', random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES));
    }

    public function correctProvider(): array
    {
        return [
            [ 'foobar' ],
            [ 'baz' ],
            [ 'testtest' ],
            [ 'johnniedoedoe' ],
            [ 'johnniedoeei!' ],
        ];
    }

    public function incorrectProvider(): array
    {
        return [
            [ 'john3' ],
            [ 'j0hn' ],
            [ 'john!' ],
            [ 'johnie' ],
            [ 'johniedoe' ],
            [ 'john doe' ],
            [ 'j0hn@example.org' ],
            [ 'j0hn@example.com' ],
            [ 'j0hn@3xample.org' ],
        ];
    }

    /**
     * @dataProvider correctProvider
     * @param string $value
     */
    public function testSimilarityCorrect($value)
    {
        $rule = new Similarity();

        $user = new User();
        $user->email = "john@example.org";
        $user->name = "john doe";
        Auth::shouldReceive('user')->andReturn($user);

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', $value, null, $validator));
    }

    /**
     * @dataProvider incorrectProvider
     * @param string $value
     */
    public function testSimilarityIncorrect($value): void
    {
        $rule = new Similarity();

        $user = new User();
        $user->email = "john@example.org";
        $user->name = "john doe";
        Auth::shouldReceive('user')->andReturn($user);

        $validator = Mockery::mock(Validator::class);
        $validator->shouldReceive('errors->add');
        $this->assertFalse($rule->check('password', $value, null, $validator));
    }

    public function testNoUser(): void
    {
        $rule = new Similarity();
        Auth::shouldReceive('user')->andReturnNull();

        $validator = Mockery::mock(Validator::class);
        $this->assertTrue($rule->check('password', 'foobar', null, $validator));
    }
}
