@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'error']) }}>
        <p>{{ __('Whoops! Something went wrong.') }}</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
