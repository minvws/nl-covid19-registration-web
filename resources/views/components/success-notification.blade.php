@if (session()->has('success'))
<div
    role="alert"
    class="ro-feedback-panel flex justify-center px-4 bg-ro-groen-tint2"
>
    <div class="flex flex-grow w-full max-w-4xl">
        <p>{{ session('success') }}</p>
    </div>
</div>
@endif
