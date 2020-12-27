<?php

namespace Tests\Feature;

use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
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

    /**
     * Check the vaccination create page functions.
     */
    public function testVaccinationCreateNotAuthenticated(): void
    {
        $response = $this
            ->get('/'.config('routes.vaccinations').'/create');
        $response->assertStatus(302);
    }

    /**
     * Check the vaccination create page functions.
     * Not available for admins.
     */
    public function testVaccinationCreateAdminUser(): void
    {
        $user = $this->setupUser(['is_admin' => true]);
        Log::shouldReceive('alert')
            ->withArgs(function ($message, $args) use ($user) {
                return $message === 'Admin user visiting registrar route' && array_diff(
                        $args, [
                        'user_id' => $user->id,
                        'ip_address' => request()->ip()
                    ]) === [];
            });
        $response = $this
            ->actingAs($user)
            ->get('/'.config('routes.vaccinations').'/create');
        $response->assertStatus(403);
    }

    /**
     * Check the vaccination create page functions.
     */
    public function testVaccinationCreate(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->get('/'.config('routes.vaccinations').'/create');
        $response->assertStatus(200);
    }

    /**
     * Check the vaccination can be stored.
     */
    public function testVaccinationStore(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => base64_encode($this->faker->bankAccountNumber),
                'serial' => base64_encode($this->faker->uuid),
                'location' => base64_encode($this->faker->city),
                'note' => base64_encode($this->faker->paragraph),
                'pubkey' => config('crypto.pubkey_client'),
            ]);
        $response->assertRedirect('/'.config('routes.vaccinations').'/create')->assertSessionHasNoErrors();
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
            ->call('post', '/' . config('routes.vaccinations'));
        $response->assertRedirect('')
            ->assertSessionHasErrors('bsn')
            ->assertSessionHasErrors('serial')
            ->assertSessionHasErrors('location')
            ->assertSessionHasErrors('pubkey');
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
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => $this->faker->bankAccountNumber,
                'serial' => $this->faker->uuid,
                'location' => $this->faker->city,
                'pubkey' => config('crypto.pubkey_client'),
            ]);
        $response->assertRedirect('')
            ->assertSessionHasErrors();
//            ->assertSessionHasErrors('bsn')     // might give false positives
//            ->assertSessionHasErrors('serial')
//            ->assertSessionHasErrors('location');
        $this->assertEmpty(Vaccination::all());
    }

    /**
     * Check the vaccination are stored double encrypted.
     */
    public function testVaccinationStoreCheckForSmimeEnvelope(): void
    {
        $user = $this->setupUser();
        $this->actingAs($user)
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => base64_encode($this->faker->bankAccountNumber),
                'serial' => base64_encode($this->faker->uuid),
                'location' => base64_encode($this->faker->city),
                'note' => base64_encode($this->faker->paragraph),
                'pubkey' => config('crypto.pubkey_client'),
            ]);
        $vaccination = Vaccination::firstOrFail();
        $this->assertStringContainsString(
            'Content-Type: application/pkcs7-mime; smime-type=enveloped-data; name="smime.p7m"',
            $vaccination->registration
        );
    }

    /**
     * Check the used pubkey fingerprints are stored in vaccination.
     */
    public function testVaccinationStoreKeyIds(): void
    {
        $user = $this->setupUser();
        $this->actingAs($user)
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => base64_encode($this->faker->bankAccountNumber),
                'serial' => base64_encode($this->faker->uuid),
                'location' => base64_encode($this->faker->city),
                'note' => base64_encode($this->faker->paragraph),
                'pubkey' => config('crypto.pubkey_client'),
            ]);
        $vaccination = Vaccination::firstOrFail();
        $this->assertNotEmpty($vaccination->keyid_server);
        $this->assertNotEmpty($vaccination->keyid_client);
        $this->assertEquals(64, strlen($vaccination->keyid_client));
        $this->assertEquals(40, strlen($vaccination->keyid_server));
    }

    /**
     * Check the vaccination can be stored.
     */
    public function testVaccinationPubkeyValidation(): void
    {
        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => base64_encode($this->faker->bankAccountNumber),
                'serial' => base64_encode($this->faker->uuid),
                'location' => base64_encode($this->faker->city),
                'note' => base64_encode($this->faker->paragraph),
                'pubkey' => $this->faker->sha256,
            ]);
        $response->assertRedirect('')->assertSessionHasErrors('pubkey');
        $this->assertEmpty(Vaccination::all());
    }
}
