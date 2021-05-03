@props(['active'])

<li>
    <a
        @if ($attributes->has('cypress-tag'))
            {{ cypress($attributes->get('cypress-tag')) }}
            @php
                unset($attributes['cypress-tag']);
            @endphp
        @endif
        {!! $active ? 'aria-current="page"' : '' !!}
        {{ $attributes }}>
        {{ $slot }}
    </a>
</li>
