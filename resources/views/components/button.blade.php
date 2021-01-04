<button {{ $attributes->merge(['class' => 'ro-button']) }}>
    <span>
        {{ $slot }}
    </span>
</button>
