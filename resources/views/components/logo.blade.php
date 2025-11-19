@if(config('app.mode') == 'ZKVI')
    <x-logo-zkvi />
@elseif(config('app.rijkshuisstijl'))
    <x-logo-rijkshuisstijl />
@else
    <x-logo-brba />
@endif
