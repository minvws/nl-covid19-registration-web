@props(['submit'])

<div {{ $attributes->merge(['class' => '']) }}>
    @isset($title)
    <h2>{{ $title }}</h2>
    @endisset

    @isset($description)
    <p class="mb-4">{{ $description }}</p>
    @endisset

    <form wire:submit.prevent="{{ $submit }}">
        <div class="ro-content-panel">
            {{ $form }}

            @isset($actions)
            <div class="flex items-center justify-end mt-4">
                {{ $actions }}
            </div>
            @endisset
        </div>
    </form>
</div>
