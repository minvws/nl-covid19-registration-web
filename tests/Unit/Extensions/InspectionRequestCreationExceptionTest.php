<?php

declare(strict_types=1);

namespace Tests\Unit\Extensions;

use App\Exceptions\InspectionRequestCreationException;
use Tests\TestCase;

class InspectionRequestCreationExceptionTest extends TestCase
{
    public function testException()
    {
        $e = new \Exception("foobarred");
        $this->assertEquals(
            "Could not create inspection request: foobarred",
            InspectionRequestCreationException::fromPrevious($e)->getMessage()
        );

        $this->assertEquals(
            "Could not create inspection request: not logged in.",
            InspectionRequestCreationException::notLoggedIn()->getMessage()
        );
    }
}
