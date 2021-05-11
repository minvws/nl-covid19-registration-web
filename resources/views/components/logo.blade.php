@if(config('app.mode') == 'ZKVI')
    <a href="" class="zkvi-logo">
        <img src="/img/zkvi-logo.svg" alt="ZKVI" />
    </a>
@elseif(config('app.env') == "staging" and !Session::get('logo') )
    <a href="?logo=1" class="ro-logo">
        <img src="/img/staging-logo.svg" alt="{{ __('Staging environment') }} logo" />
        {{ __('Staging environment') }}
    </a>
@else
    <a href="{{ config('app.env') == "staging" ? "?logo=0" : "" }}" class="ro-logo">
        <img src="/img/ro-logo.svg" alt="Rijksoverheid logo" />
        Rijksoverheid
    </a>
@endif
