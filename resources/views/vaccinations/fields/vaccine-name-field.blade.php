<div class="required">
    <label for="vaccine_name">{{  __('Vaccine name') }}</label>
    <div>
        <x-required />{{-- Hidden by JS when not applicable --}}
        <select id="vaccine_name" name="vaccine_name" aria-describedby="vaccine_name_error">
            @foreach ($vaccineProductNames as $key => $vaccine)
                <option value="{{ $key }}">{{ $vaccine }}</option>
            @endforeach
        </select>
        <x-input-error for="vaccine_name" id="vaccine_name_error" />
    </div>
</div>
