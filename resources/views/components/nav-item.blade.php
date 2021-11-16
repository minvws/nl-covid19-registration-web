@props(['active'])

<li>
    <a
        {!! $active ? 'aria-current="page"' : '' !!}
        {{ $attributes }}>
        {{ $slot }}
    </a>
</li>
