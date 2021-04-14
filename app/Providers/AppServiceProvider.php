<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Validator::extend('brba_commonlist', 'App\Validators\BrbaCommonList@check');
        Validator::extend('brba_numeric', 'App\Validators\BrbaNumeric@check');
        Validator::extend('brba_similarity', 'App\Validators\BrbaSimilarity@check');
    }
}
