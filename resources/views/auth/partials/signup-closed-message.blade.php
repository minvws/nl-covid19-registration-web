<section>
    <h2>@lang('BRBA available until 31 December 2026')</h2>
    <p>
        @lang('BRBA remains available until and including 31 December 2026 to register vaccinations of the current campaign. Please enter all open registrations as soon as possible, and no later than 31 December 2026.')
    </p>
    <h2>@lang('Sign up for BRBA')</h2>
    <p>
        @lang('From :date and on, it is no longer possible to sign up for a new BRBA account using a username and password. However, the existing accounts with username and password can still be used to log in.', ['date' => config('registration.closed_date')])
    </p><p>
        @lang('To use BRBA without an existing account, you can use a UZI card with a physician\'s profile.')
    </p><p>
        @lang('Do you have a UZI card? Then you can also log in to BRBA with your UZI card and a card reader.')
    </p>
</section>
