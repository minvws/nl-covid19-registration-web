<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DisabledVaccinationApiControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    protected function setUp(): void
    {
        putenv('M2M_ENABLED=false');

        parent::setUp();
        parent::createApplication();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testGetPubKeyWithoutM2mEnabled(): void
    {
        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "GET",
            "/v1/pubkey",
            [],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
                "HTTP_X_PUBKEY" => config("crypto.pubkey_client"),
            ]
        );
        $response->assertStatus(404);
    }
}
