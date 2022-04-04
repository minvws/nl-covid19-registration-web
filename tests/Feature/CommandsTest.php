<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * Class CommandsTest.
 *
 * @author annejan@noprotocol.nl
 */
class CommandsTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Check an admin user can created on command.
     */
    public function testAdminCreate(): void
    {
        $this->assertEmpty(User::whereIsAdmin(true)->get());
        $return = Artisan::call('admin:create', [
            'email' => $this->faker->email,
            'name' => $this->faker->name,
            'password' => $this->faker->password,
        ]);
        $this->assertEquals(0, $return);
        $this->assertCount(1, User::whereIsAdmin(true)->get());
    }

    /**
     * Check an admin user can created on command.
     */
    public function testAdminCreateNoPassword(): void
    {
        $this->assertEmpty(User::whereIsAdmin(true)->get());
        $return = Artisan::call('admin:create', [
            'email' => $this->faker->email,
            'name' => $this->faker->name,
            'password' => null
        ]);
        $this->assertEquals(1, $return);
        $this->assertEmpty(User::whereIsAdmin(true)->get());
    }
}
