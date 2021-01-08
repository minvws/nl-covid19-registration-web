@props(['active'])

<a
    {{ $attributes->merge(['class' => 'ro-nav-link'.(($active ?? false) ? ' font-bold' : '')]) }}
    {!! $active ? 'aria-current="page"' : '' !!}>
    {{ $slot }}
</a>
