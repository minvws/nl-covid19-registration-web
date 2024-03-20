<?php

declare(strict_types=1);

namespace App\Http\Controllers\Signup;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Redirect;

/**
 * Class Controller
 * @package App\Http\Controllers
 */
class MainController extends BaseController
{
    /**
     * Main index page
     *
     * @return RedirectResponse|Application|Factory|View
     */
    public function index()
    {
        if (!config('registration.enabled')) {
            return Redirect::to(config('registration.redirect_url'));
        }
        return view('signup.index');
    }
}
