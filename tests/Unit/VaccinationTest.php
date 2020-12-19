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

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationCreatedAt()
    {
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
        $this->assertNotEquals($vaccination->getOriginal('created_at'), $vaccination->created_at);
        $this->assertEquals(now()->format('Y-m-d'), $vaccination->created_at->format('Y-m-d'));
        $data = json_decode(base64_decode($vaccination->getOriginal('created_at')));
        $this->assertObjectHasAttribute('iv', $data);
        $this->assertObjectHasAttribute('value', $data);
        $this->assertObjectHasAttribute('mac', $data);
    }

    /**
     * Store a vaccination.
     *
     * @return void
     */
    public function testVaccinationSynchronisedAt()
    {
        $user = User::factory()->create();
        $this->be($user);
        $vaccination = Vaccination::create([
            'registration' => 'DUMMY',
        ]);
        $this->assertNull($vaccination->synchronised_at);
        $this->assertEquals($vaccination->getOriginal('synchronised_at'), $vaccination->synchronised_at);
        $vaccination->synchronised_at = now();
        $vaccination->save();
        $vaccination = Vaccination::findOrFail($vaccination->id);
        $this->assertNotEquals($vaccination->getOriginal('synchronised_at'), $vaccination->synchronised_at);
        $this->assertEquals(now()->format('Y-m-d'), $vaccination->synchronised_at->format('Y-m-d'));
        $data = json_decode(base64_decode($vaccination->getOriginal('synchronised_at')));
        $this->assertObjectHasAttribute('iv', $data);
        $this->assertObjectHasAttribute('value', $data);
        $this->assertObjectHasAttribute('mac', $data);
    }
}
