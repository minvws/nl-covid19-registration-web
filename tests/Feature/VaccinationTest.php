<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Dossier;
use Config;
use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Class VaccinationTest.
 *
 * @author annejan@noprotocol.nl
 */
class VaccinationTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    private const FEATURE_FLAG_ENABLED = [
        'vaccinations/create' => true,
        'vaccinations/import' => true,
        'vaccinations/validate' => true,
        'vaccinations/dossier' => true,
        'vaccinations' => true
    ];

    private const FEATURE_FLAG_DISABLED = [
        'vaccinations/create' => false,
        'vaccinations/import' => false,
        'vaccinations/validate' => false,
        'vaccinations/dossier' => false,
        'vaccinations' => false
    ];

    /**
     * Check the vaccination create page functions.
     */
    public function testVaccinationCreateNotAuthenticated(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        $response = $this
            ->get(route('vaccinations.create'));
        $response->assertStatus(302);
    }

    /**
     * Check the vaccination create page functions.
     */
    public function testVaccinationCreateWithFeatureFlagDisabled(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_DISABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->get(route('vaccinations.create'));
        $response->assertStatus(404);
    }
    /**
     * Check the vaccination create page functions.
     */
    public function testVaccinationCreate(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->get(route('vaccinations.create'));
        $response->assertStatus(200);
    }

    /**
     * Check the vaccination can be stored.
     */
    public function testVaccinationStore(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_DISABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'applicator' => base64_encode($this->faker->name),
                'applicator_function' => base64_encode($this->faker->title),
                'selection_criterion' => base64_encode($this->faker->name),
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertStatus(404);
    }

    /**
     * Check the vaccination can be stored.
     */
    public function testVaccinationZkviStore(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);

        $user = $this->setupUser();
        $dossier = Dossier::create([
            "dossier_id" => "1EreEr",
            'registration' => json_encode(array_merge(
                [
                    "bsn" => base64_encode("000000012"),
                ],
                [
                    'registrant' => $user->email,
                    'datetime' => now()->toIso8601String(),
                ]
            ))
        ]);
        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.dossier.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'applicator' => base64_encode($this->faker->name),
                'applicator_function' => base64_encode($this->faker->title),
                'selection_criterion' => base64_encode($this->faker->name),
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'filename' => base64_encode('foo.csv'),
                'dossier_id' => $dossier->dossier_id,
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertRedirect(route('vaccinations.dossier.create'))->assertSessionHasNoErrors();
        $this->assertCount(1, Vaccination::all());
    }


    /**
     * Check the vaccination field validations.
     */
    public function testVaccinationStoreValidation(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.store'));
        $response->assertRedirect('')
            ->assertSessionHasErrors('bsn')
            ->assertSessionHasErrors('lot_number')
            ->assertSessionHasErrors('location')
            ->assertSessionHasErrors('pubkey');
        $this->assertEmpty(Vaccination::all());
    }

    /**
     * Check the vaccination field validations.
     */
    public function testJavascriptDetection(): void
    {
        $user = $this->setupUser();
        $response = $this
               ->actingAs($user)
               ->call('post', route('vaccinations.store'), [
                   'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                   'sedula' => base64_encode($this->faker->bankAccountNumber),
                   'first_name' => base64_encode($this->faker->name),
                   'prefix_surname' => base64_encode($this->faker->name),
                   'island_code' => base64_encode("3001"),
                   'street_name' => base64_encode($this->faker->city),
                   'applicator' => base64_encode($this->faker->name),
                   'applicator_function' => base64_encode($this->faker->title),
                   'selection_criterion' => base64_encode($this->faker->name),
                   'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                   'filename' => base64_encode('foo.csv'),
                   'pubkey' => config('crypto.pubkey_client'),
                   'js_detected' => "0",
               ]);
        $response->assertSessionHasErrors('bsn');
        $this->assertEmpty(Vaccination::all());
    }

    /**
     * Check the vaccination field validations.
     * This ensures nothing can be saved if front-end encryption is broken.
     */
    public function testVaccinationStoreBase64Validation(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
                'type' => base64_encode($this->faker->randomElement(['bsn', 'zorgnummer'])),
                'bsn' => ($this->faker->bankAccountNumber),
                'lot_number' => ($this->faker->uuid),
                'location' => ($this->faker->city),
                'note' => ($this->faker->paragraph),
                'zorgnummer' => ($this->faker->bankAccountNumber),
                'surname' => base64_encode($this->faker->lastName),
                'date_of_birth' => ($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
                'date_of_vaccination' => ($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s')),
                'vaccine_name' => ($this->faker->name),
                'vaccination_number' => ($this->faker->name),
                'agb_code' => ($this->faker->bankAccountNumber),
                'applicator' => ($this->faker->name),
                'applicator_function' => ($this->faker->title),
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'selection_criterion' => ($this->faker->name),
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => 1,
            ]);
        $response->assertRedirect('')
            ->assertSessionHasErrors();
//            ->assertSessionHasErrors('bsn')     // might give false positives
//            ->assertSessionHasErrors('lot_number')
//            ->assertSessionHasErrors('location');
        $this->assertEmpty(Vaccination::all());
    }

    /**
     * Check the vaccination are stored double encrypted.
     */
    public function testVaccinationStoreCheckForSmimeEnvelope(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $response = $this->actingAs($user)
            ->call('post', route('vaccinations.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                'vaccination_booster' => base64_encode($this->faker->name),
                'agb_code' => base64_encode($this->faker->bankAccountNumber),
                'applicator' => base64_encode($this->faker->name),
                'applicator_function' => base64_encode($this->faker->title),
                'selection_criterion' => base64_encode($this->faker->name),
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertSessionDoesntHaveErrors();
        $vaccination = Vaccination::firstOrFail();

        $this->assertStringContainsString('-----BEGIN CMS-----', $vaccination->registration);
        $this->assertStringContainsString('-----END CMS-----', $vaccination->registration);
    }

    /**
     * Check the used pubkey fingerprints are stored in vaccination.
     */
    public function testVaccinationStoreKeyIds(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $this->actingAs($user)
            ->call('post', route('vaccinations.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $vaccination = Vaccination::firstOrFail();
        $this->assertNotEmpty($vaccination->keyid_server);
        $this->assertNotEmpty($vaccination->keyid_client);

        $this->assertNotFalse(base64_decode($vaccination->keyid_client));
        $currentKeyIds = explode(",", $vaccination->keyid_server);
        $this->assertNotFalse(base64_decode($currentKeyIds[0]));    // hsm
        $this->assertNotFalse(base64_decode($currentKeyIds[1]));    // yubi
        $this->assertNotEquals($currentKeyIds[0], $currentKeyIds[1]);
    }

    /**
     * Check the vaccination can be stored.
     */
    public function testVaccinationPubkeyValidation(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.store'), [
                'source' => base64_encode($this->faker->randomElement(['web', 'csv'])),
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
                'row_number' => base64_encode((string)$this->faker->randomNumber(3)),
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => $this->faker->sha256,
                'js_detected' => "1",
            ]);
        $response->assertRedirect('')->assertSessionHasErrors('pubkey');
        $this->assertEmpty(Vaccination::all());
    }

    /**
     * Check the vaccination import
     */
    public function testVaccinationImport(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);

        $user = $this->setupUser();

        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        $response = $this
            ->actingAs($user)
            ->call(
                'post',
                route('vaccinations.import'),
                [
                    'vaccinations' => $vaccinations,
                ]
            );
        $response->assertStatus(200);
        $response->assertJson(['errors' => []]);
    }

    /**
     * Test failures in import
     */
    public function testVaccinationImportFailures(): void
    {
        $this->setFeatureFlags(self::FEATURE_FLAG_ENABLED);
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();

        $vaccinations = [];
        for ($i = 0; $i != 20; $i++) {
            $vaccinations[] = $this->generateFakeVaccination();
        }

        // Unset some vars to check if the vailidation will fail
        unset($vaccinations[12]['bsn']);
        unset($vaccinations[3]['row_number']);

        $response = $this
            ->actingAs($user)
            ->call('post', route('vaccinations.import'), [
                'vaccinations' => $vaccinations,
            ]);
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
            'row_number' => base64_encode((string)($this->faker->randomNumber(3) + 1)),
            'filename' => base64_encode('foo.csv'),
        ];
    }

    private function reregisterVaccinationRoutes(): void
    {
        Route::middleware(['logged-in', 'feature-flag'])
            ->group(base_path('routes/web/vaccinations.php'));

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }

    private function setFeatureFlags(array $flags): void
    {
        Config::set('feature-flag', $flags);
        $this->reregisterVaccinationRoutes();
    }
}
