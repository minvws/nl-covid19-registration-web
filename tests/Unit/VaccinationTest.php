<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

/**
 * Class VaccinationTest.
 *
 * @author annejan@noprotocol.nl
 */
class VaccinationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationCreate()
    {
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
        $this->assertNotEmpty($vaccination->registration);
        $this->assertNotEquals('DUMMY', $vaccination->registration);
    }

    /**
     * Can't store a Vaccination without "being" a User.
     *
     * @return void
     */
    public function testVaccinationCreateNoUser()
    {
        $this->expectException('ErrorException');
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
        $this->assertNull($vaccination);
    }

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationEncryption()
    {
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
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
        $this->assertEquals('DUMMY', $plain);
    }

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationEncryptionYubi()
    {
        Config::set("crypto.certificates_recipients", [env('CERTIFICATE_HSM_TEST'), env('CERTIFICATE_YUBI_TEST')]);
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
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
        $this->assertEquals('DUMMY', $plain);
    }
}
