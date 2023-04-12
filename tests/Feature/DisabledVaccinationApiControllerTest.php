<?php

declare(strict_types=1);

namespace Tests\Feature;

class DisabledVaccinationApiControllerTest extends TestCase
{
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
                "SSL_CLIENT_CERT" => file_get_contents(base_path() . '/tests/fixtures/uzi/uzi-correct.cert'),
                "HTTP_X_PUBKEY" => config("crypto.frontend_pubkey"),
            ]
        );
        $response->assertStatus(404);
    }
}
