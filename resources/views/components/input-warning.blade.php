@props(['for'])

<p {{ $attributes->merge(['class' => 'warning hidden']) }} role="group" aria-label="{{__('warning') }}"><span>{{__('Warning') }}:</span></p>
