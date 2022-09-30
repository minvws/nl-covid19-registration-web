<?php

declare(strict_types=1);

namespace App\Validators;

use App\Services\Signup\Bag\BagService;

/**
 * Class BagValidator
 *
 * This validator will check a postal code + house number field and see if its present in the dutch BAG register.
 *
 * @package App\Validators
 * @author jthijssen@noxlogic.nl
 */
class BagValidator
{
    /**
     * BagValidator constructor.
     *
     * @param BagService $bagService
     */
    public function __construct(
        protected BagService $bagService
    ) {
    }

    /**
     * @param mixed $field
     * @param mixed $value
     * @param mixed $param
     * @param mixed $validator
     * @return bool
     */
    public function checkBag($field, $value, $param, $validator): bool
    {
        if (!is_array($param)) {
            $param = array($param);
        }

        $pc = $validator->getData()[$param[0] ?? 'zipcode'] ?? '';
        $hn = $validator->getData()[$param[1] ?? 'house_number'] ?? '';
        if (empty($pc) || empty($hn)) {
            return false;
        }

        return $this->bagService->queryFirst($pc . " " . $hn) !== null;
    }
}
