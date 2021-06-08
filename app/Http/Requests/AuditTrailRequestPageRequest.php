<?php

namespace App\Http\Requests;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class AuditTrailRequestPageRequest.
 */
class AuditTrailRequestPageRequest extends FormRequest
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
            'uuid' => 'required|exists:audit_trail_requests,id',
            'checked_pages' => 'required'
        ];
    }
}
