<?php

declare(strict_types=1);

namespace App\Models\Casts;

use App\Services\SmimeService;
use Illuminate\Contracts\Database\Eloquent\CastsInboundAttributes;

/**
 * Class SmimeCast
 *
 * @author jthijssen@noxlogic.nl
 */
class SmimeCast implements CastsInboundAttributes
{
    /** @var SmimeService */
    protected $smimeService;

    /**
     * SmimeCast constructor.
     */
    public function __construct()
    {
        // We cannot use constructor DI as these cast classes are not regularly constructed. We need to resolve
        // the smime service manually here.
        $this->smimeService = resolve(SmimeService::class);
    }

    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string $key
     * @param mixed $value
     * @param array $attributes
     * @return mixed|string
     */
    public function set($model, $key, $value, $attributes)
    {
        return $this->smimeService->encrypt($value);
    }
}
