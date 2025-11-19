<div class="radio">
    <input
        type="radio"
        id="vaccination_number_{{ $value }}"
        name="vaccination_number"
        aria-describedby="vaccination_number_error"
        value="{{ $value }}"
        @checked($checked)>
    <label for="vaccination_number_{{ $value }}">{{ $label }}</label>
</div>
