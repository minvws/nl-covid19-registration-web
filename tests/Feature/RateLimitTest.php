<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class RateLimitTest.
 *
 * @author annejan@noprotocol.nl
 */
class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return void
     */
    public function testWebThrottle()
    {
        $response = $this->get('/');
        $response->assertHeader('X-Ratelimit-Limit', 60);
    }

    /**
     * @return void
     */
    public function testWebThrottle429()
    {
        for ($x = 59; $x >= 0; $x--) {
            $response = $this->get('/');
            $response
                ->assertStatus(302)
                ->assertHeader('X-RateLimit-Remaining', $x);
        }
        $response = $this->get('/');
        $response->assertStatus(429);
    }
}
