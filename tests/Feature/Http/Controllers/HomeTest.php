<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use Tests\Feature\TestCase;

/**
 * Class HomeTest.
 */
class HomeTest extends TestCase
{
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

        $response = $this
            ->be($user)
            ->get(route('home'));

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
