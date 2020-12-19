<?php

namespace Tests;

use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Class TestCase.
 *
 * @package Tests
 * @author brouwer@annejan.com
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * @param array $attributes
     * @return User
     */
    protected function setupUser($attributes = []): User
    {
        /** @var User $user */
        $user = User::factory()->create($attributes);
        $user->ownedTeams()->save(Team::forceCreate([
            'user_id' => $user->id,
            'name' => explode(' ', $user->name, 2)[0]."'s test team",
            'personal_team' => true,
        ]));
        $this->be($user);
        return $user;
    }
}
