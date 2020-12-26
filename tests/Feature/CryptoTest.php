<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vaccination;
use gnupg;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;
use SodiumException;
use Tests\TestCase;

/**
 * Class CryptoTest.
 *
 * @author annejan@noprotocol.nl
 */
class CryptoTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Check the used pubkey fingerprints are stored in vaccination.
     * @throws SodiumException
     */
    public function testVaccinationKeyIds(): void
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
        $this->assertEquals(sodium_bin2hex(
            sodium_crypto_generichash(
                base64_decode(
                    config('crypto.pubkey_client')
                )
            )
        ), $vaccination->keyid_client);
        $gpg = new gnupg();
        $info = $gpg->import(config('crypto.pubkey_server'));
        $this->assertEquals($info['fingerprint'], $vaccination->keyid_server);
    }

    /**
     * Check the encrypted json array format.
     */
    public function testVaccinationEncryptedJsonArray(): void
    {
        $bsn = base64_encode($this->faker->bankAccountNumber);
        $serial = base64_encode($this->faker->uuid);
        $location = base64_encode($this->faker->city);
        $note = base64_encode($this->faker->paragraph);
        Config::set('crypto.pubkey_server', env('PUBKEY_TEST'));
        $user = $this->setupUser();
        $time = now();
        $this->actingAs($user)
            ->call('post', '/'.config('routes.vaccinations'), [
                'bsn' => $bsn,
                'serial' => $serial,
                'location' => $location,
                'note' => $note,
                'pubkey' => config('crypto.pubkey_client'),
            ]);
        $vaccination = Vaccination::firstOrFail();
        $gpg = new gnupg();
        $gpg->import( env('PRIVKEY_TEST'));
        $gpg->adddecryptkey($vaccination->keyid_server, '');
        $plain = $gpg->decrypt($vaccination->registration);
        $this->assertJson($plain);
        $this->assertJsonStringEqualsJsonString(json_encode([
            "bsn" => $bsn,
            "serial" => $serial,
            "location" => $location,
            "note" => $note,
            "registrant" => $user->email,
            "datetime" => $time->toIso8601String(),
        ]), $plain);
    }
}
