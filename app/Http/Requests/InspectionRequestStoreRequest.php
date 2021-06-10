<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\Base64;
use Auth;
use Illuminate\Foundation\Http\FormRequest;

final class InspectionRequestStoreRequest extends FormRequest
{
    private const BSN = 'bsn';
    private const DOB = 'date_of_birth';
    private const VACCINE_NAME = 'vaccine_name';
    private const LOT_NUMBER = 'lot_number';
    private const REASON = 'reason';
    private const FILTER_FIELDS = [self::BSN, self::DOB, self::VACCINE_NAME, self::LOT_NUMBER, self::REASON];

    public function authorize(): bool
    {
        return Auth::guard()->check();
    }

    public function rules(): array
    {
        return [
            self::BSN => ['nullable', new Base64()],
            self::DOB => ['nullable', new Base64()],
            self::VACCINE_NAME => ['nullable', new Base64()],
            self::LOT_NUMBER => ['nullable', new Base64()],
            self::REASON => ['required', new Base64()],
        ];
    }

    public function encodeFilterData(): string
    {
        return json_encode(
            array_filter(array_combine(
                self::FILTER_FIELDS,
                array_map(function ($value) {
                    return $this->get($value);
                }, self::FILTER_FIELDS)
            ))
        ) ?: '';
    }
}
