<?php

namespace Tests\Feature;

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

        $response->assertStatus(200);
    }

    /**
     * An other basic test example.
     *
     * @return void
     */
    public function testGetCss()
    {
        $response = $this->get('/css/app.css');

        $response->assertStatus(200);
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
}
