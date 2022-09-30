<?php

declare(strict_types=1);

namespace Tests\Unit\Validators;

use App\Services\Signup\Bag\BagService;
use App\Validators\BagValidator;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Validation\Validator;
use Mockery;
use Tests\TestCase;

class BagValidatorTest extends TestCase
{
    protected BagService $bagMock;
    protected BagValidator $validator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->bagMock = Mockery::mock(BagService::class);
        $this->validator = new BagValidator($this->bagMock);
    }

    public function testValidator(): void
    {
        $data = [
            'zipcode' => '1234ab',
            'house_number' => '123',

            'postcode' => '9999zz',
            'huisnr' => '41',
        ];
        $val = new Validator(Mockery::mock(Translator::class), $data, []);

        // Check happy path
        $this->bagMock->shouldReceive('queryFirst')->with('1234ab 123')->andReturn([
            "omschrijving" => "Eenstraat 123, 1111AA Amsterdam",
            "identificatie" => "adr-11111111111111111111111111111111",
        ]);
        $res = $this->validator->checkBag("", "", [], $val);
        $this->assertTrue($res);

        // Check alternative parameters
        $this->bagMock->shouldReceive('queryFirst')->with('9999zz 41')->andReturn([
            "omschrijving" => "Eenstraat 123, 1111AA Amsterdam",
            "identificatie" => "adr-11111111111111111111111111111111",
        ]);
        $res = $this->validator->checkBag("", "", ['postcode', 'huisnr'], $val);
        $this->assertTrue($res);

        // Check unknown parameters
        $this->bagMock->shouldNotReceive('queryFirst');
        $res = $this->validator->checkBag("", "", ['notexisting1', 'notexisting2'], $val);
        $this->assertFalse($res);
    }

    public function testFailedBagCall(): void
    {
        $data = [
            'zipcode' => '1234ab',
            'house_number' => '123',
        ];
        $val = new Validator(Mockery::mock(Translator::class), $data, []);


        // Check failed bag call
        $this->bagMock->shouldReceive('queryFirst')->with('1234ab 123')->andReturnNull();
        $res = $this->validator->checkBag("", "", [], $val);
        $this->assertFalse($res);
    }

    public function testArray(): void
    {
        $data = [
            'zipcode' => '1234ab',
            'house_number' => '123',
        ];
        $val = new Validator(Mockery::mock(Translator::class), $data, []);

        $this->bagMock->shouldNotReceive('queryFirst');
        $res = $this->validator->checkBag("", "", "a string", $val);
        $this->assertFalse($res);
    }
}
