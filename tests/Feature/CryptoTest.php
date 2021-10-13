<?php

namespace Tests\Feature;

use App\Models\Organisation;
use App\Models\User;
use App\Models\Vaccination;
use App\Rules\Base64;
use gnupg;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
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
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = $this->setupUser();
        $response = $this->actingAs($user)
            ->call('post', '/' . config('routes.vaccinations'), [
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
                'vaccination_number_3_booster' => base64_encode($this->faker->boolean),
                'agb_code' => base64_encode($this->faker->bankAccountNumber),
                'applicator' => base64_encode($this->faker->name),
                'applicator_function' => base64_encode($this->faker->title),
                'selection_criterion' => base64_encode($this->faker->name),
                'sedula' => base64_encode($this->faker->bankAccountNumber),
                'first_name' => base64_encode($this->faker->name),
                'prefix_surname' => base64_encode($this->faker->name),
                'island_code' => base64_encode("3001"),
                'street_name' => base64_encode($this->faker->city),
                'row_number' => base64_encode($this->faker->randomNumber(3)),
                'filename' => base64_encode('foo.csv'),
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertSessionDoesntHaveErrors();
        $vaccination = Vaccination::firstOrFail();
        $this->assertEquals(sodium_bin2hex(
            sodium_crypto_generichash(
                base64_decode(
                    config('crypto.pubkey_client')
                )
            )
        ), $vaccination->keyid_client);

        $certificates = config('crypto.certificates_recipients');
        $this->assertNotNull($certificates);

        $contents = [];
        foreach ($certificates as $certificate) {
            $content = file_get_contents($certificate);
            $this->assertNotFalse($content);
            /** @var array $info */
            $info = openssl_x509_parse($content);
            $contents[] = $info['serialNumberHex'];
        }

        $testContents = collect($contents)->join(",");
        $this->assertEquals($testContents, $vaccination->keyid_server);
    }


    /**
     * Check the encrypted json array format for yubi encryption
     */
    public function testVaccinationYubiEncryptedJsonArray(): void
    {
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $source = base64_encode($this->faker->randomElement(['web', 'csv']));
        $type = base64_encode($this->faker->randomElement(['bsn', 'zorgnummer']));
        $bsn = base64_encode($this->faker->bankAccountNumber);
        $lotNumber = base64_encode($this->faker->uuid);
        $location = base64_encode($this->faker->city);
        $note = base64_encode($this->faker->paragraph);
        $zorgNummer = base64_encode($this->faker->bankAccountNumber);
        $surname = base64_encode($this->faker->lastName);
        $dateOfBirth = base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s'));
        $date = base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s'));
        $vaccineName = base64_encode($this->faker->name);
        $vaccinationNumber = base64_encode($this->faker->name);
        $booster = base64_encode(1);
        $abgCode = base64_encode($this->faker->bankAccountNumber);
        $applicator = base64_encode($this->faker->name);
        $function = base64_encode($this->faker->title);
        $selectionCriterion = base64_encode($this->faker->name);
        $row_number = base64_encode($this->faker->randomNumber(3));
        $sedula = base64_encode($this->faker->bankAccountNumber);
        $first_name = base64_encode($this->faker->name);
        $prefix_surname = base64_encode($this->faker->name);
        $island_code = base64_encode("3001");
        $street_name = base64_encode($this->faker->city);
        $filename = base64_encode('foo.csv');
        $adminUser = $this->setupUser();
        $user = $this->setupUser([
            "created_by" => $adminUser->id
        ]);

        /** @var User|null $admin */
        $admin = $user->createdby;
        $adminEmail = $admin->email;
        $adminName = $admin->name;

        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        // Freeze time for testing
        Carbon::setTestNow('2020-01-01 12:34:56');
        $time = now();
        $response = $this->actingAs($user)
            ->call('post', '/' . config('routes.vaccinations'), [
                'source' => $source,
                'type' => $type,
                'bsn' => $bsn,
                'lot_number' => $lotNumber,
                'location' => $location,
                'note' => $note,
                'zorgnummer' => $zorgNummer,
                'surname' => $surname,
                'date_of_birth' => $dateOfBirth,
                'date_of_vaccination' => $date,
                'vaccine_name' => $vaccineName,
                'vaccination_number' => $vaccinationNumber,
                'vaccination_number_3_booster' => $booster,
                'agb_code' => $abgCode,
                'applicator' => $applicator,
                'applicator_function' => $function,
                'selection_criterion' => $selectionCriterion,
                'sedula' => $sedula,
                'first_name' => $first_name,
                'prefix_surname' => $prefix_surname,
                'island_code' => $island_code,
                'street_name' => $street_name,
                'row_number' => $row_number,
                'filename' => $filename,
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertSessionDoesntHaveErrors();
        $vaccination = Vaccination::firstOrFail();
        $descriptor_spec = [
            ["pipe", "r"],
            ["pipe", "w"],
            ["pipe", "w"],
        ];
        $cmd = 'openssl cms -decrypt -inform PEM -inkey ' . env('KEY_YUBI_TEST') . ' ' . env('CERTIFICATE_YUBI_TEST');
        $process = proc_open($cmd, $descriptor_spec, $pipes);
        $this->assertTrue(is_resource($process));
        fwrite($pipes[0], $vaccination->registration);
        fclose($pipes[0]);
        $plain = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $this->assertEmpty($error);
        $this->assertEquals(0, proc_close($process));
        $this->assertJson($plain);

        $this->assertJsonStringEqualsJsonString(json_encode([
            "source" => $source,
            "type" => $type,
            "bsn" => $bsn,
            "zorgnummer" => $zorgNummer,
            "surname" => $surname,
            "date_of_birth" => $dateOfBirth,
            "date_of_vaccination" => $date,
            "lot_number" => $lotNumber,
            "location" => $location,
            "note" => $note,
            "vaccine_name" => $vaccineName,
            "vaccination_number" => $vaccinationNumber,
            'vaccination_number_3_booster' => $booster,
            "agb_code" => $abgCode,
            "applicator" => $applicator,
            "applicator_function" => $function,
            'sedula' => $sedula,
            'first_name' => $first_name,
            'prefix_surname' => $prefix_surname,
            'island_code' => $island_code,
            'street_name' => $street_name,
            "row_number" => $row_number,
            "filename" => $filename,
            "selection_criterion" => $selectionCriterion,
            "registrant" => $user->email,
            "datetime" => $time->toIso8601String(),
            "row_number" => $row_number,
            "filename" => $filename,
            "organisation" => $organisation->agb_code,
            "registrant_name" => $user->name,
            "registrant" => $user->email,
            "user_role" => "registrant",
            "admin_email" => $adminEmail,
            "admin_name" => $adminName
        ]), $plain);
    }

    /**
     * Check the encrypted json array format for HSM encryption
     */
    public function testVaccinationEncryptedHsmJsonArray(): void
    {
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $source = base64_encode($this->faker->randomElement(['web', 'csv']));
        $type = base64_encode($this->faker->randomElement(['bsn', 'zorgnummer']));
        $bsn = base64_encode($this->faker->bankAccountNumber);
        $lotNumber = base64_encode($this->faker->uuid);
        $location = base64_encode($this->faker->city);
        $note = base64_encode($this->faker->paragraph);
        $zorgNummer = base64_encode($this->faker->bankAccountNumber);
        $surname = base64_encode($this->faker->lastName);
        $dateOfBirth = base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s'));
        $date = base64_encode($this->faker->dateTimeThisMonth->format('Y-m-d H:i:s'));
        $vaccineName = base64_encode($this->faker->name);
        $vaccinationNumber = base64_encode($this->faker->name);
        $booster = base64_encode(1);
        $abgCode = base64_encode($this->faker->bankAccountNumber);
        $applicator = base64_encode($this->faker->name);
        $function = base64_encode($this->faker->title);
        $selectionCriterion = base64_encode($this->faker->name);
        $row_number = base64_encode($this->faker->randomNumber(3));
        $sedula = base64_encode($this->faker->bankAccountNumber);
        $first_name = base64_encode($this->faker->name);
        $prefix_surname = base64_encode($this->faker->name);
        $island_code = base64_encode("3001");
        $street_name = base64_encode($this->faker->city);
        $filename = base64_encode('foo.csv');
        $adminUser = $this->setupUser();
        $user = $this->setupUser([
            "created_by" => $adminUser->id
        ]);

        $organisation = Organisation::factory()->create();
        $user->organisation_id = $organisation->id;
        $user->save();

        /** @var User|null $admin */
        $admin = $user->createdby;
        $adminEmail = $admin->email;
        $adminName = $admin->name;

        // Freeze time for testing
        Carbon::setTestNow('2020-01-01 12:34:56');
        $time = now();
        $response = $this->actingAs($user)
            ->call('post', '/' . config('routes.vaccinations'), [
                'source' => $source,
                'type' => $type,
                'bsn' => $bsn,
                'lot_number' => $lotNumber,
                'location' => $location,
                'note' => $note,
                'zorgnummer' => $zorgNummer,
                'surname' => $surname,
                'date_of_birth' => $dateOfBirth,
                'date_of_vaccination' => $date,
                'vaccine_name' => $vaccineName,
                'vaccination_number' => $vaccinationNumber,
                'vaccination_number_3_booster' => $booster,
                'agb_code' => $abgCode,
                'applicator' => $applicator,
                'applicator_function' => $function,
                'selection_criterion' => $selectionCriterion,
                'sedula' => $sedula,
                'first_name' => $first_name,
                'prefix_surname' => $prefix_surname,
                'island_code' => $island_code,
                'street_name' => $street_name,
                'row_number' => $row_number,
                'filename' => $filename,
                'pubkey' => config('crypto.pubkey_client'),
                'js_detected' => "1",
            ]);
        $response->assertSessionDoesntHaveErrors();
        $vaccination = Vaccination::firstOrFail();
        $descriptor_spec = [
            ["pipe", "r"],
            ["pipe", "w"],
            ["pipe", "w"],
        ];
        $cmd = 'openssl cms -decrypt -inform PEM -inkey ' . env('KEY_HSM_TEST') . ' ' . env('CERTIFICATE_HSM_TEST');
        $process = proc_open($cmd, $descriptor_spec, $pipes);
        $this->assertTrue(is_resource($process));
        fwrite($pipes[0], $vaccination->registration);
        fclose($pipes[0]);
        $plain = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $this->assertEmpty($error);
        $this->assertEquals(0, proc_close($process));
        $this->assertJson($plain);
        $this->assertJsonStringEqualsJsonString(json_encode([
            "source" => $source,
            "type" => $type,
            "bsn" => $bsn,
            "zorgnummer" => $zorgNummer,
            "surname" => $surname,
            "date_of_birth" => $dateOfBirth,
            "date_of_vaccination" => $date,
            "lot_number" => $lotNumber,
            "location" => $location,
            "note" => $note,
            "vaccine_name" => $vaccineName,
            "vaccination_number" => $vaccinationNumber,
            'vaccination_number_3_booster' => $booster,
            "agb_code" => $abgCode,
            "applicator" => $applicator,
            "applicator_function" => $function,
            'sedula' => $sedula,
            'first_name' => $first_name,
            'prefix_surname' => $prefix_surname,
            'island_code' => $island_code,
            'street_name' => $street_name,
            "selection_criterion" => $selectionCriterion,
            "registrant" => $user->email,
            "datetime" => $time->toIso8601String(),
            "row_number" => $row_number,
            "filename" => $filename,
            "organisation" => $organisation->agb_code,
            "registrant_name" => $user->name,
            "registrant" => $user->email,
            "user_role" => "registrant",
            "admin_email" => $adminEmail,
            "admin_name" => $adminName
        ]), $plain);
    }
}
