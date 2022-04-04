<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

/**
 * Class DocumentController
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class DocumentController extends BaseController
{
    /**
     * Show some interesting documents and links to more info.
     *
     * @return View|Factory
     */
    public function index()
    {
        return view('documents.index');
    }
}
