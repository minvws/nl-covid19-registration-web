@props(['value'])

<label {{ $attributes->merge(['class' => 'ro-label']) }}>
    {{ $value ?? $slot }}
</label>
