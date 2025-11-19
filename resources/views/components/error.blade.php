@props(['for'])

@error($for)
<p class="error">
    <span>{{ __('Error') }}:</span>
    {{ __($message) }}
</p>
@enderror
