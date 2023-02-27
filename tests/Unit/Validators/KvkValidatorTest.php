<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Services\Signup\Kvk\KvkService;
use App\Validators\KvkValidator;
use Mockery;
use Tests\TestCase;

class KvkValidatorTest extends TestCase
{
    /**
     * @var KvkService|Mockery\LegacyMockInterface|Mockery\MockInterface
     */
    protected $kvkMock;

    public function testValidator()
    {
        $validator = $this->createValidator();

        // Correct result returned
        $this->kvkMock->shouldReceive('getProfile')->with('111111111')->andReturn(["ok"]);
        $res = $validator->checkKvk(null, '111111111', null, null);
        $this->assertTrue($res);

        // No results
        $this->kvkMock->shouldReceive('getProfile')->with('22222222')->andReturn([]);
        $res = $validator->checkKvk(null, '22222222', null, null);
        $this->assertFalse($res);

        // False result
        $this->kvkMock->shouldReceive('getProfile')->with('33333333')->andReturnNull();
        $res = $validator->checkKvk(null, '33333333', null, null);
        $this->assertFalse($res);
    }

    protected function createValidator()
    {
        $this->kvkMock = Mockery::mock(KvkService::class);
        return new KvkValidator($this->kvkMock);
    }
}
