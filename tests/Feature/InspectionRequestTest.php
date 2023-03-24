<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\InspectionRequestController;
use App\Models\InspectionRequest;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

final class InspectionRequestTest extends TestCase
{
    use WithFaker;

    private const FEATURE_FLAG_ENABLED = [
        InspectionRequestController::INSPECTION_REQUESTS => true,
        InspectionRequestController::INSPECTION_REQUESTS . '/*' => true,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $keypair = sodium_crypto_box_keypair();
        Config::set("crypto.inspections_key", sodium_crypto_box_secretkey($keypair));
        Config::set("crypto.inspections_public_key", sodium_crypto_box_publickey($keypair));

        $this->createCertificateRecipients();

        $this->registerRoutes();
    }

    /**
     * @test
     */
    public function storesInspectionRequest(): void
    {
        $this->markTestSkipped('This test is skipped because public_key column does not exists. See issue #1298.');

        Config::set('feature-flag', self::FEATURE_FLAG_ENABLED);

        $user = $this->setupUser(['is_admin' => true, "is_auditor" => true]);

        $response = $this
            ->actingAs($user)
            ->post(
                route('inspection-requests.store'),
                [
                    'bsn' => base64_encode($this->faker->bankAccountNumber),
                    'lot_number' => base64_encode($this->faker->uuid),
                    'reason' => base64_encode($this->faker->catchPhrase)
                ]
            );

        self::assertCount(1, InspectionRequest::all());

        $inspectionRequest = InspectionRequest::orderBy('created_at')->first();
        self::assertNull($inspectionRequest->response);

        $response->assertRedirect(route('inspection-requests.index'));
    }

    /**
     * @test
     */
    public function shouldNotAllowNonAdminUserToFileRequest(): void
    {
        Config::set('feature-flag', self::FEATURE_FLAG_ENABLED);

        $user = $this->setupUser();
        $response = $this
            ->actingAs($user)
            ->call(
                'post',
                '/inspection-requests',
                [
                    'bsn' => base64_encode($this->faker->bankAccountNumber),
                    'lot_number' => base64_encode($this->faker->uuid)
                ]
            );
        $response->assertStatus(403);
    }

    /**
     * @test
     */
    public function should404WhenFeatureFlagDisabled(): void
    {
        Config::set('feature-flag', []);

        $user = $this->setupUser(['is_admin' => true, "is_auditor" => true]);
        $response = $this
            ->actingAs($user)
            ->call(
                'post',
                '/inspection-requests',
            );

        $response->assertStatus(404);
    }

    private function registerRoutes(): void
    {
        Route::middleware(['logged-in', 'auditor'])
            ->group(base_path('routes/web/inspection-requests.php'));

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }
}
