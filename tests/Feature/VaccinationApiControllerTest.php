<?php

namespace Tests\Feature;

use Config;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vaccination;
use MinVWS\PUZI\UziConstants;
use Illuminate\Support\Carbon;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class VaccinationApiControllerTest.
 *
 */
class VaccinationApiControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        parent::createApplication();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testGetPubKey(): void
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
        $response->assertStatus(200);
        $response->assertJson([
            "data" => config("crypto.pubkey_client"),
            "errors" => []
        ]);
    }

    public function testMissingPublicKeyUpload(): void
    {
        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "POST",
            '/v1/upload',
            [
                'vaccinations' => $vaccinations,
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
            ]
        );

        $response->assertStatus(403);
        $response->assertJson(['errors' => ["No valid public key presented"]]);
    }

    public function testUpload(): void
    {
        Config::set("uzi.allowed_types", [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ]);

        Config::set("uzi.allowed_roles", [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ]);

        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "POST",
            "/v1/upload",
            [
                'vaccinations' => $vaccinations,
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
                "HTTP_X_PUBKEY" => config("crypto.pubkey_client"),
            ]
        );

        $response->assertStatus(200);
        $response->assertJson(['errors' => [], 'data' => []]);

        $this->assertCount(20, vaccination::all());
    }

    public function testInvalidUziCertificateUpload(): void
    {
        Config::set("uzi.allowed_types", [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ]);

        Config::set("uzi.allowed_roles", [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ]);

        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "POST",
            "/v1/upload",
            [
                'vaccinations' => $vaccinations,
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-incorrect.cert'),
                "HTTP_X_PUBKEY" => config("crypto.pubkey_client"),
            ]
        );

        $response->assertStatus(302);
//        $response->assertJson(['errors' => ["No valid client certificate presented"], 'data' => []]);
    }

    public function testUploadInvalidVaccinations(): void
    {
        Config::set("uzi.allowed_types", [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ]);

        Config::set("uzi.allowed_roles", [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ]);

        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        // Unset some vars to check if the vailidation will fail
        unset($vaccinations[12]['bsn']);
        unset($vaccinations[3]['row_number']);

        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "POST",
            "/v1/upload",
            [
                'vaccinations' => $vaccinations,
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
                "HTTP_X_PUBKEY" => config("crypto.pubkey_client"),
            ]
        );

        $response->assertStatus(400);
        $response->assertJson(['errors' => [
            'vaccinations.3.row_number' => [
               'Vaccinations.3.row_number is verplicht.',
            ],
            'vaccinations.12.bsn' => [
                'Vaccinations.12.bsn is verplicht.',
            ]
        ]]);
    }

    public function testGetNotifications(): void
    {
        Config::set("uzi.allowed_types", [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ]);

        Config::set("uzi.allowed_roles", [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ]);

        $user = $this->setupUser([
            "email" => "12345678@uzi.pas"
        ]);

        UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => json_encode(['note' =>  'This is a required field']),
        ]);

        UserNotification::factory()->create([
            'user_id' => $user->id,
            'message' => json_encode(['surname' => 'BSN: Failed because name is not identical or fuzzy matching.']),
        ]);

        // Machine interacting with API makes a new keypair to encrypt the notifications against
        // Sending the new created public key as hex header
        $keypair = sodium_crypto_box_keypair();
        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "GET",
            "/v1/notifications",
            [],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
                // Sending a new public key to the api
                "HTTP_X_PUBKEY" => sodium_bin2hex(sodium_crypto_box_publickey($keypair)),
            ]
        );
        $response->assertStatus(200);

        // Get the actual content from the response
        $content = json_decode($response->getContent(), true);
        $results = $content["data"];
        $this->assertCount(2, $results);

        // Decrypt the message from the first notification
        $decryptedMessage = sodium_crypto_box_seal_open(
            sodium_hex2bin($results[0]["message"]),
            $keypair
        );

        // Note: UserNotification::getLocalizedEncryptedMessage does translate the key of the message
        $this->assertEquals(json_encode(['Notitie' =>  'This is a required field']), $decryptedMessage);

        // Decrypt the message from the first notification
        $decryptedMessage = sodium_crypto_box_seal_open(sodium_hex2bin($results[1]["message"]), $keypair);

        $this->assertEquals(json_encode([
            'Achternaam / Geboortenaam' =>  'BSN: Failed because name is not identical or fuzzy matching.'
        ]), $decryptedMessage);
    }

    public function testMissingCertificateGetNotifications()
    {
        // Fetch them through GET v1/notifications
        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "GET",
            "/v1/notifications",
            [
                "X-PUBKEY" => config("crypto.pubkey_client")
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
            ]
        );
        $response->assertStatus(302);
//        $response->assertJson(['errors' => ["No valid client certificate presented"]]);
    }

    public function testMissingPubKeyGetNotifications()
    {
        // Fetch them through GET v1/notifications
        $response = $this->call(
            "GET",
            "/v1/notifications",
            [],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
            ]
        );
        $response->assertStatus(403);
        $response->assertJson(['errors' => ["No valid public key presented"]]);
    }

    public function testMarkNotificationResolved(): void
    {
        Config::set("uzi.allowed_types", [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ]);

        Config::set("uzi.allowed_roles", [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ]);

        $user = $this->setupUser([
            "email" => "12345678@uzi.pas"
        ]);

        $notification = UserNotification::create([
            'user_id' => $user->id,
            'message' => json_encode(['note' =>  'This is a required field']),
            'registered_at' => Carbon::now()
        ]);

        // Test the post request
        $response = $this->withHeaders(["Accept" => "application/json"])->call(
            "POST",
            "/v1/notifications/markResolved",
            [
                "resolvedIds" => json_encode([$notification->id])
            ],
            [],
            [],
            [
                "SSL_CLIENT_VERIFY" => "SUCCESS",
                "SSL_CLIENT_CERT" => file_get_contents(__DIR__ . '/cert/uzi-correct.cert'),
                "HTTP_X_PUBKEY" => config("crypto.pubkey_client"),
            ]
        );
        $response->assertStatus(200);
        $response->assertJson(['errors' => [], 'data' => []]);

        // Test if the message has been resolved
        $resolvedStatus = UserNotification::find($notification->id)->resolved_at;
        $this->assertNotNull($resolvedStatus);
    }

    /**
     * Generate a fake vaccination
     *
     * @return array
     */
    protected function generateFakeVaccination()
    {
        return [
            'type' => base64_encode($this->faker->randomElement(['bsn', 'zorgnummer'])),
            'bsn' => base64_encode($this->faker->bankAccountNumber),
            'lot_number' => base64_encode($this->faker->uuid),
            'location' => base64_encode($this->faker->city),
            'note' => base64_encode($this->faker->paragraph),
            'zorgnummer' => base64_encode($this->faker->bankAccountNumber),
            'surname' => base64_encode($this->faker->lastName),
            'date_of_birth' => base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
            'date_of_vaccination' => base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
            'vaccine_name' => base64_encode($this->faker->name),
            'vaccination_number' => base64_encode($this->faker->name),
            'agb_code' => base64_encode($this->faker->bankAccountNumber),
            'applicator' => base64_encode($this->faker->name),
            'applicator_function' => base64_encode($this->faker->title),
            'selection_criterion' => base64_encode($this->faker->name),
            'sedula' => base64_encode($this->faker->bankAccountNumber),
            'first_name' => base64_encode($this->faker->name),
            'prefix_surname' => base64_encode($this->faker->name),
            'island_code' => base64_encode("3001"),
            'street_name' => base64_encode($this->faker->city),
            'pubkey' => config('crypto.pubkey_client'),
            // Random number could return row number 0 which is not valid
            // Adding +1 here as a workaround
            'row_number' => base64_encode($this->faker->randomNumber(3) + 1),
            'filename' => base64_encode('foo.csv'),
        ];
    }
}
