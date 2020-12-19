<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class VaccinationTest.
 *
 * @author annejan@noprotocol.nl
 */
class VaccinationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic relationship test.
     *
     * @return void
     */
    public function testVaccinationUserRelationship()
    {
        /** @var Vaccination $vaccination */
        $vaccination = Vaccination::factory()->create();
        $this->assertInstanceOf(User::class, $vaccination->user);
    }
}
