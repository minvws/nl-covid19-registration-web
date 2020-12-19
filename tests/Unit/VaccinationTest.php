<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\Vaccination;
use gnupg;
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
            'data' => 'DUMMY',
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
        Config::set('crypto.pubkey_server', env('PUBKEY_TEST'));
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
        $gpg = new gnupg();
        $gpg->import( env('PRIVKEY_TEST'));
        $gpg->adddecryptkey('1EF869B12FB65DFCB4CBF631C61B69A5C08351F4', '');
        $plain = $gpg->decrypt($vaccination->registration);
        $this->assertEquals('DUMMY', $plain);
    }
}
