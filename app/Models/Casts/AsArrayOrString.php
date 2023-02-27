<?php

declare(strict_types=1);

namespace App\Models\Casts;

use Illuminate\Contracts\Database\Eloquent\Castable;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class AsArrayOrString implements Castable
{
    /**
     * Get the caster class to use when casting from / to this cast target.
     *
     * @param  array  $arguments
     * @return CastsAttributes
     */
    public static function castUsing(array $arguments): CastsAttributes
    {
        /**
         * @psalm-suppress MissingTemplateParam
         */
        return new class implements CastsAttributes
        {
            public function get(mixed $model, string $key, mixed $value, array $attributes)
            {
                if (! isset($attributes[$key])) {
                    return null;
                }

                $data = json_decode($attributes[$key], true);

                return is_array($data) ? $data : $value;
            }

            public function set(mixed $model, string $key, mixed $value, array $attributes)
            {
                return [$key => is_array($value) ? json_encode($value) : $value];
            }

            public function serialize(mixed $model, string $key, mixed $value, array $attributes): mixed
            {
                return $value;
            }
        };
    }
}
