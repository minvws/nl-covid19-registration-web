@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'error']) }}>{{ $message }}</p>
@enderror
