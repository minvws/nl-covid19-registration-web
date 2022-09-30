@props(['for'])

@error($for)
<p class="error">{{ __($message) }}</p>
@enderror
