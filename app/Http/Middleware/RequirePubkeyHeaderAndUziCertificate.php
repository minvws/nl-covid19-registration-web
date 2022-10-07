<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\UziPasService;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use MinVWS\PUZI\Exceptions\UziException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class Api
 *
 * Middleware that will only allow valid API requests:
 * Pubkey header
 * Uzi certificate
 *
 * @package App\Http\Middleware
 */
class RequirePubkeyHeaderAndUziCertificate
{
    /** @var UziPasService */
    protected $uziService;
    /**
     * UziController constructor.
     *
     * @param UziPasService $uziService
     */
    public function __construct(UziPasService $uziService)
    {
        $this->uziService = $uziService;
    }

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $pubKey = $request->header("X-PUBKEY");
        if (!$pubKey) {
            return new JsonResponse(
                ['errors' => ["No valid public key presented"], 'data' => []],
                Response::HTTP_FORBIDDEN
            );
        }
        try {
            $this->uziService->getUserFromUzi($request);
            return $next($request);
        } catch (UziException $exception) {
            return new JsonResponse(
                ['errors' => ["No valid client certificate presented"],
                'data' => []],
                Response::HTTP_FORBIDDEN
            );
        }
    }
}
