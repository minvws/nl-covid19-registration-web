@if (session()->has('success'))
<section role="alert" class="confirmation no-print">
    <div>
        <p>{{ session('success') }}</p>
    </div>
</section>
@endif
