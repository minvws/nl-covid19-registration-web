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
     * @var string[]
     */
    static $JS = [
        'app.js',
    ];

    /**
     * @param string $file
     * @return Application|ResponseFactory|Response
     */
    public function js(string $file)
    {
        if (!in_array($file, self::$JS)) {
            abort(404);
        }
        return response((string)file_get_contents(base_path('dist/js/'.$file)), 200, [
            'Content-Type' => 'application/javascript',
        ]);
    }
}
