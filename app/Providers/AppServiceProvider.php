<?php

declare(strict_types=1);

namespace App\Providers;

use App\Loggers\ViepLogger;
use App\Services\FeatureFlagging\FeatureFlaggingServiceInterface;
use App\Services\FeatureFlagging\PathFeatureFlaggingService;
use App\Services\VaccinationNumber\VaccinationNumberFormatter;
use App\Services\VaccinationNumber\VaccinationNumberFormatterInterface;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use MinVWS\Logging\Laravel\LogService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        require_once base_path() . '/app/Functions/DegradedMode.php';
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        /** @var string $mode *
         * Add specific module language files if possible
         */
        $mode = env('APP_MODE', '');
        if ($mode != "") {
            // Prevent dir traversal issue caused by rogue APP_MODE setting
            $realPath = realpath($this->app->resourcePath('lang/' . strtolower($mode)));
            if ($realPath != false && strpos($realPath, $this->app->resourcePath('lang')) === 0) {
                $this->app['translation.loader']->addJsonPath($realPath);
            }
        }

        Validator::extend('commonlist', 'App\Validators\CommonList@check');
        Validator::extend('not_numeric', 'App\Validators\NotNumeric@check');
        Validator::extend('similarity', 'App\Validators\Similarity@check');
        Validator::extend('bag', 'App\Validators\BagValidator@CheckBag');
        Validator::extend('kvk', 'App\Validators\KvkValidator@CheckKvk');
        Validator::extend('bsn', 'App\Validators\BsnValidator@CheckBsn');
        Validator::extend('otp', 'App\Validators\OtpValidator@CheckOtp');

        App::singleton(VaccinationNumberFormatterInterface::class, VaccinationNumberFormatter::class);

        $this->app->bind(FeatureFlaggingServiceInterface::class, function ($app) {
            return new PathFeatureFlaggingService(config('feature-flag'));
        });


        // Add new DB logger for viep audit log
        if (config('logging.vieplog_enabled', false)) {
            $viepLogger = new ViepLogger(config('logging.vieplog.public_key'));
            $logService = $this->app->make(LogService::class);
            $logService->addLogger($viepLogger);
        }
    }
}
