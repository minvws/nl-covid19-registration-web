@if(config('app.mode') == 'ZKVI')
    <a 
        href="" 
        class="zkvi-logo" 
        aria-label="{{__('Logo ZKVI, go to ZKVI homepage') }}">
        <img src="/img/zkvi-logo.svg" alt="{{__('Logo ZKVI') }}" />
    </a>
@elseif(config('app.env') == "staging" and !Session::get('logo') )
    <a 
        href="?logo=1" 
        class="ro-logo" 
        aria-label="{{__('ZKVI staging logo, go to ZKVI staging homepage') }}">
        <img src="/img/staging-logo.svg" alt="{{ __('Staging environment') }} logo" />
        {{ __('Staging environment') }}
    </a>
@else
    <a 
        href="{{ config('app.env') == "staging" ? "?logo=0" : "" }}" 
        class="ro-logo" 
        aria-label="{{__('Rijksoverheid logo, go to the homepage') }}">
        <img src="/img/ro-logo.svg" alt="Rijksoverheid logo" />
        Rijksoverheid
    </a>
@endif
