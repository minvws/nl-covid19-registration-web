<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

/**
 * Class HomeTest.
 */
class HomeTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * test home page is visible.
     * @dataProvider isAdminDataset
     */
    public function testHomePageIsVisible(bool $isAdmin): void
    {
        $user = $this->setupUser([
            'is_admin' => $isAdmin,
            'active' => true,
        ]);

        Auth::login($user);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText(__('Logout'));
    }

    public function isAdminDataset(): array
    {
        return [
            [true],
            [false],
        ];
    }
}
