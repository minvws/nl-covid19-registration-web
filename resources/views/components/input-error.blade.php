@props(['for'])

@if ($errors->has($for))
    <p {{ $attributes->merge(['class' => 'error']) }} role="group" aria-label="{{__('error') }}">
        <span>{{ __('Error') }}:</span>
        {{ $errors->first($for) }}
    </p>
@else
    <p {{ $attributes->merge(['class' => 'error hidden']) }} role="group" aria-label="{{__('error') }}">
        <span>{{__('Error') }}:</span>
    </p>
@endif
