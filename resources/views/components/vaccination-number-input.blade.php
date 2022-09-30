<div>
    <input
        type="radio"
        id="vaccination_number_{{ $numberPrefix . $number }}"
        name="vaccination_number"
        aria-describedby="vaccination_number_error"
        value="{{ $numberPrefix . $number }}"
        @checked($checked)>
    <label for="vaccination_number_{{ $numberPrefix . $number }}">{{ $formattedNumber }}{{ $text ? ' ' . $text : '' }}</label>
</div>
