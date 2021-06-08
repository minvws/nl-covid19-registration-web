@if (session()->has('success'))
<section role="alert" class="confirmation no-print">
    <div>
        <p>{{ session('success') }}</p>
    </div>
</section>
@endif

@if (session()->has('error'))
<section role="alert" class="error no-print">
    <div>
        <p>{{ session('error') }}</p>
    </div>
</section>
@endif

