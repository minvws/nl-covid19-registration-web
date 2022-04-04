<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\GeneralNotification;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GeneralNotificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::hasUser() && Auth::user()?->canCreateNotifications();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
            ],
            'description' => [
                'required',
                'string',
            ],
            'category' => [
                'required',
                'string',
                Rule::in(array_keys(GeneralNotification::possibleCategories())),
            ],
            'notification_class' => [
                'required',
                'string',
                Rule::in(array_keys(GeneralNotification::possibleNotificationClasses())),
            ],
            'start_date' => [
                'nullable',
                'date',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'needs_confirmation' => [
                'nullable',
                'boolean',
            ],
            'is_enabled' => [
                'nullable',
                'boolean',
            ],
            'created_by' => [
                'required',
            ]
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_enabled' => (bool) $this->is_enabled,
            'created_by' => Auth::id(),
        ]);
    }
}
