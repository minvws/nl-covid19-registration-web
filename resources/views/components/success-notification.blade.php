@if (session()->has('success'))
<div
    role="alert"
    class="ro-success-panel flex justify-center px-4 bg-ro-groen-tint2"
>     
    <div class="flex flex-grow w-full max-w-4xl space-x-4">
        <span class="flex-2 icon"></span>
        <p class="flex-grow pt-1">
            {{ session('success') }}
        </p>
    </div>
</div>
@endif
