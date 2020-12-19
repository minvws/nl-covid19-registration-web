<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

/**
 * Class UserTest.
 *
 * @author annejan@noprotocol.nl
 */
class UserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic relationship test.
     *
     * @return void
     */
    public function testUserVaccinationsRelationship()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->assertInstanceOf(Collection::class, $user->vaccinations);
        $this->assertEmpty($user->vaccinations);
        /** @var Vaccination $vaccination */
        $vaccination = Vaccination::factory()->create([
            'user_id' => $user->id,
        ]);
        $user = User::findOrFail($user->id);
        $this->assertCount(1, $user->vaccinations);
        $this->assertInstanceOf(Vaccination::class, $user->vaccinations->first());
        $this->assertEquals($vaccination->id, $user->vaccinations->first()->id);
    }
}
