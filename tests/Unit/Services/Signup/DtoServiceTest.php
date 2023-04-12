<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Signup;

use App\Dto\Physician;
use App\Models\H7Organisation;
use App\Services\Signup\Bag\BagService;
use App\Services\Signup\DtoService;
use App\Services\Signup\HmacService;
use App\Services\Signup\Kvk\KvkService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Mockery;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class DtoServiceTest extends TestCase
{
    use MatchesSnapshots;

    /**
     * @var BagService|Mockery\LegacyMockInterface|Mockery\MockInterface
     */
    protected $bagMock;
    /**
     * @var KvkService|Mockery\LegacyMockInterface|Mockery\MockInterface
     */
    protected $kvkMock;
    /**
     * @var HmacService|Mockery\LegacyMockInterface|Mockery\MockInterface
     */
    protected $cryptoMock;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('crypto.database_at_rest_key', random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES));
    }

    public function testCreateOrg()
    {
        $service = $this->createService();

        $model = new H7Organisation();
        $model->company = 'foobar bv';
        $model->category = base64_encode("not used");
        $model->commerce_number = '11112222';
        $model->zipcode = '1111AA';
        $model->house_number = '123';
        $model->contact = [
            ['name' => 'John doe', 'function' => 'foo' ],
            ['name' => 'Jane doe', 'function' => 'bar' ],
        ];
        $model->expected_vaccinations = base64_encode("not used");
        $model->signatory_name = "john";
        $model->signatory_email = "john@example.org";
        $model->signatory_phone = "06111111111";

        $dto = $service->createOrganisationFromModel($model);
        $this->assertMatchesObjectSnapshot($dto);
    }

    public function testCreateExportDataFromPhysician()
    {
        $service = $this->createService();

        $org = new \App\Dto\Organisation();
        $org->setPracticeName('practice');
        $org->setPracticePhone('0613242525');
        $org->setCommerceNumber('11113333');
        $org->setZipcode("1112ab");
        $org->setHouseNumber('123');
        $org->setKvkInfo(['bar' => 'foo']);
        $org->setBagInfo(['foo' => 'bar']);

        $physician = $this->createPhysician();
        $physician->setSignupWithOtp(false);
        $physician->addOrganisation($org);
        $this->assertMatchesJsonSnapshot($service->createExportDataFromPhysician($physician));

        $org = new \App\Dto\Organisation();
        $org->setPracticeName('practice');
        $org->setPracticePhone('0613242525');
        $org->setCommerceNumber('11113333');
        $org->setCompany('company');
        $org->setZipcode("1112ab");
        $org->setExpectedVaccinations(base64_encode("not used"));
        $org->setCreatedAt(Carbon::createFromTimestamp(1500000000));
        $org->setHouseNumber('123');
        $org->setKvkInfo(['bar' => 'foo']);
        $org->setBagInfo(['foo' => 'bar']);

        $physician = $this->createPhysician();
        $physician->setSignupWithOtp(true);
        $physician->addOrganisation($org);
        $this->assertMatchesJsonSnapshot($service->createExportDataFromPhysician($physician));
    }

    protected function createService()
    {
        $this->bagMock = Mockery::mock(BagService::class);
        $this->kvkMock = Mockery::mock(KvkService::class);
        $this->cryptoMock = Mockery::mock(HmacService::class);

        return new DtoService($this->bagMock, $this->kvkMock, $this->cryptoMock);
    }

    protected function createPhysician()
    {
        $physician = new Physician();
        $physician->setBsn("000000024");
        $physician->setCreatedAt(Carbon::createFromTimestamp(1600000000));
        $physician->setDeliveryBagInfo([]);
        $physician->setDeliveryBagInfo([]);
        $physician->setDeliveryHousenumber('24');
        $physician->setDeliveryName("john doe");
        $physician->setDeliveryZipcode("1234ab");
        $physician->setEmail("john@example.org");
        $physician->setExpectedVaccinations(base64_encode("not used"));
        $physician->setMetadata('255.255.255.255', 'user-agent');
        $physician->setName("john doe");
        $physician->setPhone("0611111111");

        return $physician;
    }
}
