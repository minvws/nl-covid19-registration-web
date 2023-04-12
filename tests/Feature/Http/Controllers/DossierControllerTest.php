<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Dossier;
use App\Models\Organisation;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Tests\Feature\TestCase;

/**
 * Class DossierControllerTest.
 *
 */
class DossierControllerTest extends TestCase
{
    use WithFaker;

    private const FEATURE_FLAG_ENABLED = [
        'dossier/create' => true,
        'dossier/lookup' => true,
        'dossier/import' => true,
        'dossier' => true
    ];

    private const FEATURE_FLAG_DISABLED = [
        'dossier/create' => false,
        'dossier/lookup' => false,
        'dossier/import' => false,
        'dossier' => false
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCertificateRecipients();
    }

    public function testCreateDossierWhenFeatureFlagDisabled(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_DISABLED);

        $user = $this->setupUser();
        $response = $this->actingAs($user)->get("/dossier/create");
        $response->assertStatus(404);
        $response = $this->actingAs($user)->post("/dossier", $this->generateFakeDossier());
        $response->assertStatus(404);
    }

    // TODO: improve these tests
    public function testCreateDossier(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);

        $user = $this->setupUser([
            'organisation_id' => Organisation::factory(),
        ]);
        $response = $this->actingAs($user)->get("/dossier/create");
        $response->assertStatus(200);
    }

    public function testStoreDossier(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);

        $user = $this->setupUser();
        $this->assertCount(0, Dossier::all());
        $response = $this->actingAs($user)->post("/dossier", $this->generateFakeDossier());
        $response->assertSessionHasNoErrors();
        $response->assertStatus(200);
        $this->assertCount(1, Dossier::all());
    }

    public function testStoreDossierMissingEncryption(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);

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
    protected function generateFakeDossier(): array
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
            'health_declaration' => base64_encode('1'),
            'vaccination_number' => base64_encode($this->faker->name),
            'vaccination_booster' => base64_encode($this->faker->name),
            'agb_code' => base64_encode($this->faker->bankAccountNumber),
            'applicator' => base64_encode($this->faker->name),
            'location' => base64_encode($this->faker->name),
            'applicator_function' => base64_encode($this->faker->title),
            'selection_criterion' => base64_encode($this->faker->name),
            'pubkey' => config('crypto.frontend_pubkey'),
        ];
    }

    private function reregisterDossierRoutes(): void
    {
        Route::middleware(['logged-in', 'feature-flag'])
            ->group(base_path('routes/web/dossier.php'));

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }

    private function setFeatureFlags(array $flags): void
    {
        Config::set('feature-flag', $flags);
        $this->reregisterDossierRoutes();
    }
}
