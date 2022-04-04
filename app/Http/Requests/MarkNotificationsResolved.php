<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class MarkNotificationsResolved extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::guard()->check();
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
     * Get the validation error message.
     *
     * @return array|string|null
     */
    public function messages()
    {
        return [
            "resolvedIds.required" => __('No data provided')
        ];
    }
}
