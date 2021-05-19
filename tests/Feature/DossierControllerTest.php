<?php

namespace Tests\Feature;

use App\Models\Dossier;
use App\Models\Organisation;
use Config;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vaccination;
use MinVWS\PUZI\UziConstants;
use Illuminate\Support\Carbon;
use App\Models\UserNotification;
use App\Providers\DossierServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Class DossierControllerTest.
 *
 */
class DossierControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    // protected function setUp(): void
    // {
    //     parent::setUp();
    //     parent::createApplication();
    // }

    // protected function tearDown(): void
    // {
    //     parent::tearDown();
    // }

    // TODO: improve these tests
    public function testCreateDossier(): void
    {
        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
        ]);
        $response = $this->actingAs($user)->get("/dossier/create");
        $response->assertStatus(200);
    }

    public function testStoreDossier(): void
    {
        $user = $this->setupUser();
        $this->assertCount(0, Dossier::all());
        $response = $this->actingAs($user)->post("/dossier", $this->generateFakeDossier());
        $response->assertSessionHasNoErrors();
        $response->assertStatus(200);
        $this->assertCount(1, Dossier::all());
    }

    public function testStoreDossierMissingEncryption(): void
    {
        $user = $this->setupUser();
        $this->assertCount(0, Dossier::all());
        $dossier = $this->generateFakeDossier();
        $dossier["bsn"] = "I am not encrypted!";
        $response = $this->actingAs($user)->post("/dossier", $dossier);
        $response->assertSessionDoesntHaveErrors([__("Invalid base64 encoding. Please re-enter data.")]);
        $response->assertStatus(302);
        $this->assertCount(0, Dossier::all());
    }

    /**
     * Generate a fake dossier
     *
     * @return array
     */
    protected function generateFakeDossier()
    {
        return [
            'js_detected' => '1',
            'bsn' => base64_encode($this->faker->bankAccountNumber),
            'lot_number' => base64_encode($this->faker->uuid),
            'note' => base64_encode($this->faker->paragraph),
            'surname' => base64_encode($this->faker->lastName),
            'date_of_birth' => base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
            'date_of_vaccination' => base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
            'vaccine_name' => base64_encode($this->faker->name),
            'health_declaration' => base64_encode(1),
            'vaccination_number' => base64_encode($this->faker->name),
            'agb_code' => base64_encode($this->faker->bankAccountNumber),
            'applicator' => base64_encode($this->faker->name),
            'location' => base64_encode($this->faker->name),
            'applicator_function' => base64_encode($this->faker->title),
            'selection_criterion' => base64_encode($this->faker->name),
            'pubkey' => config('crypto.pubkey_client'),
        ];
    }
}
