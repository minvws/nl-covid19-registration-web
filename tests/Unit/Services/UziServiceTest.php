<?php

namespace Tests\Unit\Services;

use App\Exceptions\UziException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use App\Services\UziService;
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
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Apache client cert check not passed");

        $request = new Request();
        $service->getUserFromUzi($request);
    }

    public function testCheckSSLClientFailed(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Apache client cert check not passed");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "failed");
        $service->getUserFromUzi($request);
    }

    public function testCheckNoClientCert(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No client certificate presented");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithoutValidData(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No valid UZI data found");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-001-no-valid-uzi-data.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithInvalidSAN(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No valid UZI data found");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-002-invalid-san.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithInvalidOthername(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No valid UZI data found");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-003-invalid-othername.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCertWithoutIa5string(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("No ia5String");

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
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Incorrect SAN found");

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
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("Incorrect SAN found");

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
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("CA OID not UZI register Care Provider or named employee");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-007-strict-ca-check.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckCheckStrictCA2(): void
    {
        $service = new UziService(false);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI version not 1");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-008-invalid-version.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckNotAllowedTypes(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI card type not Care Provider or named employee");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-009-invalid-types.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckNotAllowedRoles(): void
    {
        $service = new UziService(true);

        $this->expectException(UziException::class);
        $this->expectExceptionMessage("UZI role not Doctor, Assistant, Nurse or Pharmacist");

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-010-invalid-roles.cert'));

        $service->getUserFromUzi($request);
    }

    public function testCheckValidCert(): void
    {
        $service = new UziService(true);

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-011-correct.cert'));

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("12345678@uzi.pas", $user->email);
        $this->assertFalse($user->is_admin);
    }

    public function testCheckValidAdminCert(): void
    {
        $service = new UziService(true);

        $request = new Request();
        $request->server->set('SSL_CLIENT_VERIFY', "SUCCESS");
        $request->server->set('SSL_CLIENT_CERT', file_get_contents(__DIR__ . '/certs/mock-012-correct-admin.cert'));

        $user = $service->getUserFromUzi($request);
        $this->assertEquals("11111111@uzi.pas", $user->email);
        $this->assertTrue($user->is_admin);
    }
}
