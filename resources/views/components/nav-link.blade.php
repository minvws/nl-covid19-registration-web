@props(['active'])

<a
    @if ($attributes->has('cypress-tag'))
    {{ cypress($attributes->get('cypress-tag')) }}
    @php
      unset($attributes['cypress-tag']);
    @endphp
    @endif

    {{ $attributes->merge(['class' => 'ro-nav-link'.(($active ?? false) ? ' font-bold' : '')]) }}
    {!! $active ? 'aria-current="page"' : '' !!}>
    {{ $slot }}
</a>
