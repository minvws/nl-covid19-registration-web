<?php

declare(strict_types=1);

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
            'source' => ['required', new Base64()],
            'type' => ['required', new Base64()],
            'bsn' => ['required', new Base64()],
            'lot_number' => ['required', new Base64()],
            'location' => ['required', new Base64()],
            'zorgnummer' => ['required', new Base64()],
            'surname' => ['required', new Base64()],
            'date_of_birth' => ['required', new Base64()],
            'date_of_vaccination' => ['required', new Base64()],
            'note' => ['required', new Base64()],
            'vaccine_name' => ['required', new Base64()],
            'vaccination_number' => ['nullable', new Base64()],
            'vaccination_booster' => ['nullable', new Base64()],
            'agb_code' => ['required', new Base64()],
            'applicator' => ['required', new Base64()],
            'applicator_function' => ['required', new Base64()],
            'selection_criterion' => ['required', new Base64()],
            'row_number' => ['required', new Base64()],
            'sedula' => ['required', new Base64()],
            'first_name' => ['required', new Base64()],
            'prefix_surname' => ['required', new Base64()],
            'island_code' => ['required', new Base64()],
            'street_name' => ['required', new Base64()],
            'filename' => ['required', new Base64()],
            'pubkey' => ['required', new Pubkey()],
        ];
    }
}
