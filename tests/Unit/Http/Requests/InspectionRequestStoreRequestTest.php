<?php

declare(strict_types=1);

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\InspectionRequestStoreRequest;
use PHPUnit\Framework\TestCase;

final class InspectionRequestStoreRequestTest extends TestCase
{
    /**
     * @test
     * @dataProvider requestDataProvider
     */
    public function encodeFilterData(array $input, string $output)
    {
        $request = new InspectionRequestStoreRequest();
        $request->merge($input);

        self::assertEquals($output, $request->encodeFilterData());
    }

    public function requestDataProvider(): array
    {
        return [
            'Filter values should be encoded' => [
                [
                    'bsn' => '123456789',
                    'vaccine_name' => 'Jantje',
                    'lot_number' => 666
                ],
                '{"bsn":"123456789","vaccine_name":"Jantje","lot_number":666}'
            ],
            'Non-filter values should be excluded' => [
                [
                    'lot_number' => 666,
                    'foo' => 'bar'
                ],
                '{"lot_number":666}'
            ],
            'Empty values should be excluded' => [
                [
                    'bsn' => '',
                    'vaccine_name' => 'Jantje',
                    'lot_number' => 666
                ],
                '{"vaccine_name":"Jantje","lot_number":666}'
            ]
        ];
    }
}
