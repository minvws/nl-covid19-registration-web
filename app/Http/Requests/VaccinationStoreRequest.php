<?php

namespace App\Http\Requests;

use App\Rules\Base64;
use App\Rules\Pubkey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Class VaccinationStoreRequest.
 *
 * @author annejan@noprotocol.nl
 */
class VaccinationStoreRequest extends FormRequest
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
            'bsn' => ['required', new Base64],
            'serial' => ['required', new Base64],
            'location' => ['required', new Base64],
            'pubkey' => ['required', new Pubkey],
        ];
    }
}
