<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\AssetController;
use Tests\TestCase;

class PublicTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testGetFrontpage()
    {
        $response = $this->get('/');

        $response->assertStatus(302);
    }

    /**
     * An other basic test example.
     *
     * @return void
     */
    public function testGetNoJs()
    {
        $response = $this->get('/js/app.js');

        $response->assertStatus(302);
    }

    /**
     * An other basic test example.
     *
     * @return void
     */
    public function testGetNoPdf()
    {
        $pdf = reset(AssetController::$PDF);
        $response = $this->get('/pdf/' . $pdf);

        $response->assertStatus(302);
    }
}
