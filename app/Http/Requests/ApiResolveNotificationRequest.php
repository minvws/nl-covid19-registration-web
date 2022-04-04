<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiResolveNotificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "resolvedIds" => "required"
        ];
    }

    /**
     * Get the public key value
     *
     * @return array|string|null
     */
    public function getPublicKey()
    {
        return $this->header('X-PUBKEY');
    }
}
