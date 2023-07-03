<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Services\UziPilot\UziPilotLoa;
use PHPUnit\Framework\TestCase;

class UziPilotLoaTest extends TestCase
{
    /**
     * @dataProvider dataProvider
     * @param UziPilotLoa|null $minimumLoa
     * @param UziPilotLoa|null $currentLoa
     * @return void
     */
    public function testMinimumLoa(?UziPilotLoa $minimumLoa, ?UziPilotLoa $currentLoa, bool $success): void
    {
        self::assertSame($success, UziPilotLoa::isEqualOrHigher($minimumLoa, $currentLoa));
    }

    public function dataProvider(): array
    {
        return [
            [null, null, true],
            [null, UziPilotLoa::LOW, true],
            [null, UziPilotLoa::SUBSTANTIAL, true],
            [null, UziPilotLoa::HIGH, true],
            [UziPilotLoa::LOW, null, false],
            [UziPilotLoa::LOW, UziPilotLoa::LOW, true],
            [UziPilotLoa::LOW, UziPilotLoa::SUBSTANTIAL, true],
            [UziPilotLoa::LOW, UziPilotLoa::HIGH, true],
            [UziPilotLoa::SUBSTANTIAL, null, false],
            [UziPilotLoa::SUBSTANTIAL, UziPilotLoa::LOW, false],
            [UziPilotLoa::SUBSTANTIAL, UziPilotLoa::SUBSTANTIAL, true],
            [UziPilotLoa::SUBSTANTIAL, UziPilotLoa::HIGH, true],
            [UziPilotLoa::HIGH, null, false],
            [UziPilotLoa::HIGH, UziPilotLoa::LOW, false],
            [UziPilotLoa::HIGH, UziPilotLoa::SUBSTANTIAL, false],
            [UziPilotLoa::HIGH, UziPilotLoa::HIGH, true],
        ];
    }
}
