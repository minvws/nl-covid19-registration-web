<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\Crypt;

/**
 * Trait Encrypted
 *
 * @author annejan@noprotocol.nl
 * @package App\Models\Traits
 */
trait Encrypted
{
    /**
     * @param string $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        if (in_array($key, $this->encrypted)) {
            return Crypt::decrypt($value);
        }
        return $value;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->encrypted)) {
            $value = Crypt::encrypt($value);
        }
        return parent::setAttribute($key, $value);
    }
}
