<?php

declare(strict_types=1);

namespace App\Validators;

use App\Services\Signup\Kvk\KvkService;

class KvkValidator
{
    /**
     * KvkValidator constructor.
     *
     * @param KvkService $kvkService
     */
    public function __construct(
        protected KvkService $kvkService,
    ) {
    }

    /**
     * @param mixed $field
     * @param mixed $value
     * @param mixed $param
     * @param mixed $validator
     * @return bool
     */
    public function checkKvk($field, $value, $param, $validator): bool
    {
        $results = $this->kvkService->getProfile($value);
        if (is_null($results)) {
            return false;
        }

        return count($results) > 0;
    }
}
