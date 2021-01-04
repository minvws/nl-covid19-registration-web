@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'ro-feedback-panel ro-error-panel']) }}>
        <div>{{ __('Whoops! Something went wrong.') }}</div>
        <ul class="mt-2 list-square list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
