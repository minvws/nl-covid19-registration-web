<?php

declare(strict_types=1);

namespace Tests\Feature\Models;

use App\Models\User;
use App\Models\Vaccination;
use Tests\Feature\TestCase;

/**
 * Class VaccinationTest.
 *
 * @author annejan@noprotocol.nl
 */
class VaccinationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createCertificateRecipients();
    }

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationCreate(): void
    {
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
        $cmd = 'openssl cms -decrypt -inform PEM -inkey '
            . $this->getCertificateKeyPath('hsm') . ' '
            . $this->getCertificateKeyPath('yubi');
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
        $cmd = 'openssl cms -decrypt -inform PEM -inkey '
            . $this->getCertificateKeyPath('hsm') . ' '
            . $this->getCertificateKeyPath('yubi');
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
