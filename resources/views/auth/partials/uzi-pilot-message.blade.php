<section>
    <h2>@lang('Do you want to help us by logging in with UZI-pilot?')</h2>
    <p>@lang('If you participate in the pilot, you are part of a select group of healthcare professionals who provide feedback to the Ministry of Health, Welfare and Sport. This input is crucial for the modernization of identification and authentication in healthcare. An UZI-registration is required to participate. Do you have a UZI-number? Send this and your request to join the pilot in an email to <a href="mailto:info-uzi@minvws.nl">info-uzi@minvws.nl</a>. You will soon be able to register your vaccinations easily via DigiD, Yivi or UZI-pas.')</p>
    @if(\Illuminate\Support\Facades\Route::has('oidc.login'))
        <a href="{{ route('oidc.login') }}" class="button secondary">@lang('Sign in with UZI-pilot')</a>
    @endif
    @if(!empty(config('uzi_pilot.privacy_statement_url')))
        <a href="{{ config('uzi_pilot.privacy_statement_url') }}" rel="external">@lang('Privacy statement') UZI-pilot</a>
    @endif
</section>
