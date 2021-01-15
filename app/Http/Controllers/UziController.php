<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Class UziController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UziController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('uzi.login');
    }

    /**
     * @param Request $request
     */
    public function login(Request $request)
    {
        dd($request->server);
    }
}
