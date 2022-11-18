<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditTrailRequest;
use App\Models\Organisation;
use Config;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class AuditTrailControllerTest.
 *
 */
class AuditTrailControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $keypair = sodium_crypto_box_keypair();
        Config::set("crypto.audits_key", sodium_crypto_box_secretkey($keypair));
        Config::set("crypto.audits_public_key", sodium_crypto_box_publickey($keypair));

        $this->registerRoutes();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testCreatePersonRequest()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);
        $response = $this->actingAs($user)->get("/audit-trail-request/create-person-request");
        $response->assertStatus(200);
    }

    public function testCreateRegistrantRequest()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);
        $response = $this->actingAs($user)->get("/audit-trail-request/create-registrant-request");
        $response->assertStatus(200);
    }

    /**
     * Requests a new page for audit trail inspection request instance
     *
     * @param string  $start_date
     * @param string  $end_date
     * @param string  $type
     * @param array  $filters
     * @return AuditTrailRequest
     */
    public function createTestAuditRequest(string $type, array $filters, string $requester = "test@test.test")
    {
        return AuditTrailRequest::create([
            'requester' => "test@test.test",
            'public_key' => config("zkvi_pubkey_client"),
            "request_type" => $type,
            "registration" => json_encode(array_merge($filters), JSON_THROW_ON_ERROR),
            "public_key" => "test"
        ]);
    }

    public function testView()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);
        $auditTrailRequest = $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ]);
        $response = $this->actingAs($user)->get("/audit-trail-request/view/" . $auditTrailRequest->id);
        $response->assertStatus(200);
    }

    public function testIndex()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);
        $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ]);
        $response = $this->actingAs($user)->get("/audit-trail-request");
        $response->assertStatus(200);
    }

    public function testStorePersonRequest()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        $response = $this->actingAs($user)->post("/audit-trail-request/store-person-request", [
            'bsn' => base64_encode('000000012'),
            'surname' => base64_encode('test-surname'),
            'date_of_birth' => base64_encode('test-date-of-birth'),
            'role' => base64_encode('test-role'),
            'pubkey' => config('crypto.pubkey_client')
        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertCount(2, AuditTrailRequest::all());
        $requests =  AuditTrailRequest::all();
        $this->assertEquals("aggregate", $requests[0]->request_type);
        $this->assertEquals(0, $requests[0]->request_offset);
        $this->assertNotNull($requests[0]->registration);
        $this->assertEquals("person", $requests[1]->request_type);
        $this->assertEquals(0, $requests[1]->request_offset);
        $this->assertNotNull($requests[1]->registration);
    }

    public function testRegistrantRequest()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        $response = $this->actingAs($user)->post("/audit-trail-request/store-registrant-request", [
            'registrant' => base64_encode("test-registrant-email@test.test"),
            "organisation" => base64_encode("test-organisation-uuid"),
            'role' => base64_encode("test-role"),
            'pubkey' => config('crypto.pubkey_client')

        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertCount(2, AuditTrailRequest::all());
        $auditTrailRequestAggregate = AuditTrailRequest::first();
        $this->assertEquals("aggregate", $auditTrailRequestAggregate->request_type);
        $auditTrailRequest = AuditTrailRequest::all()[1];
        $this->assertEquals("registrant", $auditTrailRequest->request_type);

        $this->assertEquals(0, $auditTrailRequest->request_offset);
        $this->assertNotNull($auditTrailRequest->registration);
    }

    public function testStoreOrganisationRequest()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        $response = $this->actingAs($user)->post("/audit-trail-request/store-organisation-request", [
            "organisation" => base64_encode("test-organisation-uuid"),
            'role' => base64_encode("test-role")
        ]);
        $response->assertStatus(302);
        $this->assertCount(1, AuditTrailRequest::all());
        $auditTrailRequest = AuditTrailRequest::first();
        $this->assertEquals("organisation", $auditTrailRequest->request_type);
        $this->assertEquals(0, $auditTrailRequest->request_offset);
        $this->assertNotNull($auditTrailRequest->registration);
    }

    public function testMarkRead()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);
        $auditTrailRequest = $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ]);
        $response = $this->actingAs($user)->post("/audit-trail-request/mark-read/" . $auditTrailRequest->id, [
            "checked_marked" => "on"
        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $auditTrailRequest = AuditTrailRequest::first();
        $this->assertTrue($auditTrailRequest->resolved);
    }

    public function testRequestPage()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        // Encrypt response using harrie-5 public key
        $data = json_encode([
            "result" => [
                ["id" => 1],
                ["id" => 4],
                ["id" => 8],
                ["id" => 12],
                ["id" => 42],
            ],
            "count" => 5,
            "aggregate" => []
        ]);
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $data,
                config('crypto.audits_public_key')
            )
        );

        // Create audit trail
        $auditTrailRequest = $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ]);
        $auditTrailRequest->response = $encrypted;
        $auditTrailRequest->save();

        $response = $this->actingAs($user)->post("/audit-trail-request/request-page", [
            "uuid" => $auditTrailRequest->id,
            "checked_pages" => "on"
        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(302);
        $this->assertEquals(route("audit-trail-request.view", $auditTrailRequest->id), $response->getTargetUrl());

        $this->assertCount(2, AuditTrailRequest::all());
        $requests = AuditTrailRequest::all()->sortBy("created_at");
        $originalParent = $requests[0];
        $secondPage = $requests[1];

        // Test if the request offset has been set correctly
        $this->assertEquals(0, $originalParent->request_offset);
        $this->assertEquals(42, $secondPage->request_offset);

        // Testing parent relation
        $this->assertEquals($originalParent->id, $secondPage->parent_id);
        $this->assertNull($secondPage->response);
        $this->assertCount(1, $originalParent->children);
        $this->assertEquals($secondPage, $originalParent->children[0]);
    }

    public function testFetch()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        // Encrypt response using harrie-5 public key
        $data = json_encode([
            "result" => [
                ["id" => 1],
                ["id" => 4],
                ["id" => 8],
                ["id" => 12],
                ["id" => 42],
            ],
            "count" => 5,
            "aggregate" => []
        ]);
        $aggregateData = json_encode([
            "result" => [],
            "count" => 5,
            "aggregate" => [
                "test-user@ziekenhuis.test" => [
                    "010001" => [
                        "READ" => [
                            "count" => 42,
                            "failed_count" => 12
                        ]
                    ]
                ],
                "test-user-1@ziekenhuis.test" => [
                    "010001" => [
                        "READ" => [
                            "count" => 900,
                            "failed_count" => 2
                        ]
                    ]
                ],
                "test-user-2@ziekenhuis.test" => [
                    "030001" => [
                        "READ" => [
                            "count" => 900,
                            "failed_count" => 2
                        ]
                    ]
                ]
            ]
        ]);
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $data,
                config('crypto.audits_public_key')
            )
        );

        $encryptedAggregate = sodium_bin2hex(
            sodium_crypto_box_seal(
                $aggregateData,
                config('crypto.audits_public_key')
            )
        );

        // Create audit trail
        $auditTrailRequest = $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ], $user->email);

        // Create aggregate audit trail request
        $aggregateAuditTrailRequest = $this->createTestAuditRequest("aggregate", [
            "registrant" => "test",
            "organisation" => "test"
        ], $user->email);
        $aggregateAuditTrailRequest->response = $encryptedAggregate;
        $aggregateAuditTrailRequest->is_aggregate = true;
        $aggregateAuditTrailRequest->save();

        // Save aggegrate properties on request
        $auditTrailRequest->response = $encrypted;
        $auditTrailRequest->aggregate_id = $aggregateAuditTrailRequest->id;
        $auditTrailRequest->save();

        // Simulate frontend javascript keypair
        $keypair = sodium_crypto_box_keypair();
        $response = $this->actingAs($user)->get("/audit-trail-request/fetch/" . $auditTrailRequest->id, [
            "uuid" => $auditTrailRequest->id,
            "X-PUBKEY" => sodium_bin2hex(sodium_crypto_box_publickey($keypair)),
        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(200);
        $content = json_decode($response->getContent(), true);
        $this->assertTrue($content["success"]);

        // Attempt to decrypt results
        $decryptedResponse = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["response"]),
            $keypair
        );

        $this->assertEquals($data, $decryptedResponse);
        $decryptedAggregate = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["aggregate"]),
            $keypair
        );
        $this->assertEquals($aggregateData, $decryptedAggregate);

        $decryptedEventCodeLegend = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["eventCodeLegend"]),
            $keypair
        );
        $this->assertEquals(json_encode([
            '010001' => 'Inzage bsn bij SBV-Z',
            "030001" => "Inzage eerdere vaccinatie"
            ]), $decryptedEventCodeLegend);
    }

    public function testInvalidEventCodeFetch()
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
            "is_auditor" => true
        ]);

        // Encrypt response using harrie-5 public key
        $data = json_encode([
            "result" => [
                ["id" => 1],
                ["id" => 4],
                ["id" => 8],
                ["id" => 12],
                ["id" => 42],
            ],
            "count" => 5,
            "aggregate" => []
        ]);
        $aggregateData = json_encode([
            "result" => [],
            "count" => 5,
            "aggregate" => [
                "test-user@ziekenhuis.test" => [
                    // Invalid event code
                    "9999999" => [
                        "READ" => [
                            "count" => 42,
                            "failed_count" => 12
                        ]
                    ]
                ],
                "test-user-1@ziekenhuis.test" => [
                    // Invalid event code
                    "123456" => [
                        "READ" => [
                            "count" => 900,
                            "failed_count" => 2
                        ]
                    ]
                ],
                "test-user-2@ziekenhuis.test" => [
                    // Valid event code
                    "030001" => [
                        "READ" => [
                            "count" => 900,
                            "failed_count" => 2
                        ]
                    ]
                ]
            ]
        ]);
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $data,
                config('crypto.audits_public_key')
            )
        );

        $encryptedAggregate = sodium_bin2hex(
            sodium_crypto_box_seal(
                $aggregateData,
                config('crypto.audits_public_key')
            )
        );

        // Create audit trail
        $auditTrailRequest = $this->createTestAuditRequest("registrant", [
            "registrant" => "test",
            "organisation" => "test"
        ], $user->email);

        // Create aggregate audit trail request
        $aggregateAuditTrailRequest = $this->createTestAuditRequest("aggregate", [
            "registrant" => "test",
            "organisation" => "test"
        ], $user->email);
        $aggregateAuditTrailRequest->response = $encryptedAggregate;
        $aggregateAuditTrailRequest->is_aggregate = true;
        $aggregateAuditTrailRequest->save();

        // Save aggegrate properties on request
        $auditTrailRequest->response = $encrypted;
        $auditTrailRequest->aggregate_id = $aggregateAuditTrailRequest->id;
        $auditTrailRequest->save();

        // Simulate frontend javascript keypair
        $keypair = sodium_crypto_box_keypair();
        $response = $this->actingAs($user)->get("/audit-trail-request/fetch/" . $auditTrailRequest->id, [
            "uuid" => $auditTrailRequest->id,
            "X-PUBKEY" => sodium_bin2hex(sodium_crypto_box_publickey($keypair)),
        ]);
        $response->assertSessionDoesntHaveErrors();
        $response->assertStatus(200);
        $content = json_decode($response->getContent(), true);
        $this->assertTrue($content["success"]);

        // Attempt to decrypt results
        $decryptedResponse = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["response"]),
            $keypair
        );

        $this->assertEquals($data, $decryptedResponse);
        $decryptedAggregate = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["aggregate"]),
            $keypair
        );
        $this->assertEquals($aggregateData, $decryptedAggregate);

        $decryptedEventCodeLegend = sodium_crypto_box_seal_open(
            sodium_hex2bin($content["eventCodeLegend"]),
            $keypair
        );
        $this->assertEquals(json_encode([
            "030001" => "Inzage eerdere vaccinatie"
            ]), $decryptedEventCodeLegend);
    }

    private function registerRoutes(): void
    {
        Route::middleware(['logged-in', 'auditor'])
            ->group(base_path('routes/web/audit-trail.php'));

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }
}
