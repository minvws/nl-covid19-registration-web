<fieldset class="required grouped-choice-list">
    <legend for="vaccination_number">{{ __('Vaccination') }}</legend>
    <fieldset id="repeat-vaccination-question-fieldset" class="grouped-choice-list">
        <legend>{{ __('Repeat vaccination') }}</legend>
        <div>
            <div class="radio">
                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-yes" value="yes" required>
                <label for="repeat-vaccination-yes">{{ __('Yes') }}</label>
            </div>

            <div class="radio">
                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-no" value="no">
                <label for="repeat-vaccination-no">{{ __('No') }}, {{ __('vaccination is part of basic series') }}</label>
            </div>

            <div class="radio">
                <input type="radio" name="repeat_vaccination" id="repeat-vaccination-unknown" value="unknown">
                <label for="repeat-vaccination-unknown">{{ __('Unknown') }}</label>
            </div>
        </div>
    </fieldset>

    <fieldset id="vaccination-number-fieldset" class="grouped-choice-list hidden">
        <legend for="vaccination_number">{{ __('Vaccination number') }}</legend>
        <div>
            @foreach(range(1, config('vaccination-numbers.available')) as $vaccinationNumber)
                <x-vaccination-number-input :number="$vaccinationNumber" />
            @endforeach
            <x-vaccination-number-input :number="0" :text="__('Unknown')" />
            <x-input-error for="vaccination_number" id="vaccination_number_error" />
        </div>
    </fieldset>

    <fieldset id="booster-number-fieldset" class="grouped-choice-list hidden">
        <legend for="vaccination_number">{{ __('Repeat vaccination number') }}</legend>
        <div>
            @foreach(range(1, config('vaccination-numbers.boosters_available')) as $vaccinationNumber)
                <x-vaccination-number-input :number="$vaccinationNumber" number-prefix="BS" :text="__('repeat vaccination after basic series')" :append-number-in-label="true" />
            @endforeach
            <x-vaccination-number-input :number="0" :text="__('Unknown')" />
            <x-input-error for="vaccination_number" id="vaccination_number_error" />
        </div>
    </fieldset>
</fieldset>
