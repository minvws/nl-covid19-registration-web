<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\UziWhitelist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use App\Services\UziPasService;
use MinVWS\PUZI\Exceptions\UziException;
use MinVWS\PUZI\UziConstants;
use MinVWS\PUZI\UziReader;
use MinVWS\PUZI\UziValidator;
use Tests\TestCase;

/**
 * Class UziServiceTest.
 *
 * @author jthijssen@noxlogic.nl
 */
class UziServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testCheckRequestHasNoCert(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Webserver client cert check not passed");

        $request = new Request();
        $service->getUserFromUzi($request);
    }

    public function testCheckSSLClientFailed(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Webserver client cert check not passed");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "failed");
        $service->getUserFromUzi($request);
    }

    public function testCheckNoClientCert(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No client certificate presented");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithoutValidData(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-001-no-valid-uzi-data.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithInvalidSAN(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-002-invalid-san.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithInvalidOthername(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-003-invalid-othername.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithoutIa5string(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set(
            'SSL_CLIENT_CERT',
            file_get_contents(__DIR__ . '/certs/mock-004-othername-without-ia5string.cert')
        );

        $service->getUserFromUzi($request);
    }

    public function testCheckCertIncorrectSanData(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set(
            'SSL_CLIENT_CERT',
            file_get_contents(__DIR__ . '/certs/mock-005-incorrect-san-data.cert')
        );

        $service->getUserFromUzi($request);
    }

    public function testCheckCertIncorrectSanData2(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No UZI data found in certificate");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set(
            'SSL_CLIENT_CERT',
            file_get_contents(__DIR__ . '/certs/mock-006-incorrect-san-data.cert')
        );

        $service->getUserFromUzi($request);
    }

    public function testCheckCheckStrictCA(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("CA OID not UZI register Care Provider or named employee");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-007-strict-ca-check.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCheckStrictCA2(): void
    {
        $service = $this->getService(false);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI version not 1");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-008-invalid-version.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckNotAllowedTypes(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI card type not allowed");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-009-invalid-types.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckNotAllowedRoles(): void
    {
        $service = $this->getService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI role not Doctor, Assistant, Nurse or Pharmacist");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-010-invalid-roles.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckValidCert(): void
    {
        $service = $this->getService(true);

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-011-correct.cert'));

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("12345678@uzi.pas", $user->email);
        $this->assertFalse($user->is_admin);
    }

    public function testCheckValidAdminCert(): void
    {
        $service = $this->getService(true);

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-012-correct-admin.cert'));

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("11111111@uzi.pas", $user->email);
        $this->assertTrue($user->is_admin);
    }

    public function testCheckWhitelist(): void
    {
        $service = $this->getService(true);

        $user = User::create([
            'name' => 'john',
            'email' => 'john@example.org',
            'password' => '121',
            'is_admin' => false,
        ]);
        UziWhitelist::create([
            'uzi_number' => '12345678',
            'name' => 'John doe',
            'created_by' => $user->id,
        ]);
        UziWhitelist::create([
            'uzi_number' => '12345678',
            'name' => 'John doe',
            'created_by' => $user->id,
        ]);

        // based on uzi number
        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-013-whitelist.cert'));

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("12345678@uzi.pas", $user->email);
        $this->assertFalse($user->is_admin);

        // based on subscriber number
        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $content = file_get_contents(__DIR__ . '/certs/mock-014-whitelist-subscriber.cert');
        $request->server->set('SSL_CLIENT_CERT', $content);

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("11223344@uzi.pas", $user->email);
        $this->assertFalse($user->is_admin);
    }

    private function getService(bool $strict_ca_check): UziPasService
    {
        $allowed_types = [
            UziConstants::UZI_TYPE_CARE_PROVIDER,
            UziConstants::UZI_TYPE_NAMED_EMPLOYEE
        ];
        $allowed_roles = [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
            UziConstants::UZI_ROLE_NURSE,
            UziConstants::UZI_ROLE_PHYS_ASSISTANT,
        ];
        $admin_roles = [
            UziConstants::UZI_ROLE_DOCTOR,
            UziConstants::UZI_ROLE_PHARMACIST,
        ];
        $reader = new UziReader();
        $validator = new UziValidator($reader, $strict_ca_check, $allowed_types, $allowed_roles);

        return new UziPasService($reader, $validator, $admin_roles);
    }
}
