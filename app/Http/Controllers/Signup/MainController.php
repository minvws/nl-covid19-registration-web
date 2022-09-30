<?php

declare(strict_types=1);

namespace App\Http\Controllers\Signup;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller as BaseController;

/**
 * Class Controller
 * @package App\Http\Controllers
 */
class MainController extends BaseController
{
    /**
     * Main index page
     *
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('signup.index');
    }
}
