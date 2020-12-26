<?php

namespace Tests;

use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Class TestCase.
 *
 * @package Tests
 * @author annejan@noprotocol.nl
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
        $this->be($user);
        return $user;
    }
}
