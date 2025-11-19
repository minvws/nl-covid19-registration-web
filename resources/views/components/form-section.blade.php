@props(['submit'])

<div {{ $attributes->merge(['class' => '']) }}>
    @isset($title)
    <h2>{{ $title }}</h2>
    @endisset

    @isset($description)
    <p>{{ $description }}</p>
    @endisset

    <form wire:submit.prevent="{{ $submit }}">
        @csrf
        <fieldset>
            {{ $form }}

            @isset($actions)
            <div>
                {{ $actions }}
            </div>
            @endisset
        </fieldset>
    </form>
</div>
