<?php

namespace App\Models\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

/**
 * Class LowerCast
 *
 * @author jthijssen@noxlogic.nl
 */
class LowerCast implements CastsAttributes
{

    public function get($model, string $key, $value, array $attributes)
    {
        return strtolower($value);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        return strtolower($value);
    }
}
