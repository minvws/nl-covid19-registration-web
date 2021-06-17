<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Auth;
use App\Models\User;
use App\Rules\Base64;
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
        /** @var User $user */
        $user = Auth::user();
        $adminEmail = $user->email;
        $adminName = $user->name;

        /** @var User|null $admin */
        $admin = $user->createdby;
        if (!is_null($admin)) {
            $adminEmail = $admin->email;
            $adminName = $admin->name;
        }

        $data =  array_filter(array_combine(
            self::FILTER_FIELDS,
            array_map(function ($value) {
                return $this->get($value);
            }, self::FILTER_FIELDS)
        ));

        return json_encode(array_merge(
            $data,
            [
                'registrant' => $user->email,
                'registrant_name' => $user->name,
                "user_role" => $user->is_admin ? "admin" : "registrant",
                'admin_name' => $adminName,
                'admin_email' => $adminEmail,
                "organisation" => $user->organisation ? $user->organisation->agb_code : 'Onbekend',
                'datetime' => now()->toIso8601String()
            ]
        )) ?: '';
    }
}
