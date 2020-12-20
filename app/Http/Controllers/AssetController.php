<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

/**
 * Class AssetController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class AssetController extends Controller
{
    /**
     * @return Application|ResponseFactory|Response
     */
    public function css()
    {
        return response((string)file_get_contents(base_path('dist/css/app.css')), 200, [
            'Content-Type' => 'text/css',
        ]);
    }

    /**
     * @return Application|ResponseFactory|Response
     */
    public function js()
    {
        return response((string)file_get_contents(base_path('dist/js/app.js')), 200, [
            'Content-Type' => 'application/javascript',
        ]);
    }
}
