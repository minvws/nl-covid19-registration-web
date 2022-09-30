<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

/**
 * Class AssetController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class AssetController extends BaseController
{
    /**
     * @var string[]
     */
    protected static array $PUBLIC_JS = [
        'signup/app.js',
        'signup/app.js.map',
    ];

    /**
     * @var string[]
     */
    protected static $JS = [
        'app.js',
        'app.js.map',
        'signup/app.js',
        'signup/app.js.map',
    ];

    /**
     * @var string[]
     */
    public static $PDF = [
        'Nabestelling Uitnodigingsset 90+ mobiele ouderen naar de GGD.pdf',
    ];

    /**
     * @param string $file
     * @return Application|ResponseFactory|Response
     */
    public function js(string $file)
    {
        if (!in_array($file, (Auth::check()) ? self::$JS : self::$PUBLIC_JS)) {
            abort(404);
        }

        return response((string)file_get_contents(base_path('dist/js/' . $file)), 200, [
            'Content-Type' => 'application/javascript',
        ]);
    }

    /**
     * @param string $file
     * @return Application|ResponseFactory|Response
     */
    public function pdf(string $file)
    {
        if (!in_array($file, self::$PDF)) {
            abort(404);
        }

        return response((string)file_get_contents(base_path('dist/pdf/' . $file)), 200, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
