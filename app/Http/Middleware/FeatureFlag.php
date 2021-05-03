<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\FeatureFlagging\FeatureFlaggingServiceInterface;
use Closure;
use Illuminate\Http\Request;

/**
 * Class FeatureFlag
 *
 * @package App\Http\Middleware
 * @author Pauline Vos <info@pauline-vos.nl>
 *
 * Ensures a given path is not disabled with a feature flag.
 * Checks for full path (e.g. resource/{identifier}/action)
 * or wildcard (e.g. resource/{identifier}/* or resource/*)
 */
final class FeatureFlag
{

    /** @var FeatureFlaggingServiceInterface */
    protected $featureFlaggingService;

    /**
     * FeatureFlag constructor
     *
     * @param FeatureFlaggingServiceInterface $featureFlaggingService
     */
    public function __construct(FeatureFlaggingServiceInterface $featureFlaggingService)
    {
        $this->featureFlaggingService = $featureFlaggingService;
    }

    /**
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $path = $request->route()->uri ?? '';
        if (! $this->featureFlaggingService->isEnabled($path)) {
            abort(404);
        }

        return $next($request);
    }
}
