<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var  array<int, string>
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (HttpExceptionInterface $e, $request) {
            $view = View::exists('errors.' . $e->getStatusCode()) ? 'errors.' . $e->getStatusCode() : 'errors.http';
            return response()->view($view, [
                'title' => __(Response::$statusTexts[$e->getStatusCode()] ?? "An unknown error occurred"),
                'message' => $e->getMessage(),
                'code' => $e->getStatusCode(),
                'request' => $request,
            ], $e->getStatusCode());
        });

        $this->reportable(function (Throwable $e) {
            //
        });
    }
}
