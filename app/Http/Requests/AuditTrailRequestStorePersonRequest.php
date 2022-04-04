<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AuditTrailRequestStorePersonRequest.
 */
class AuditTrailRequestStorePersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::guard()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            'bsn' => ['required', new Base64()],
            'surname' => ['required', new Base64()],
            'date_of_birth' => ['required', new Base64()],
            'role' => ['required', new Base64()],
            'pubkey' => ['required', new Pubkey()],
        ];
    }
}
