@if (session()->has('success'))
<section 
    role="alert" 
    class="confirmation no-print"
    role="group" 
    aria-label="{{__('confirmation') }}">
    <div>
        <span>{{__('Confirmation') }}:</span>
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

