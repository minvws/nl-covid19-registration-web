<x-guest-layout>
    <section class="layout-authentication">
        <div>
            <div class="error" role="group" aria-label="{{__('error') }}">
                <span>{{__('Error') }}:</span>
                <h1>
                    {{ __('Error') }}
                    {{ __(424) }}
                </h1>

                @php($user = auth()->user())
                @if (!$user->is_admin && $user->created_by != null && $user->createdBy->active == false)
                    <p>@lang("Access denied: Your account has been disabled. Please contact your new :app_name admin. If you can't find your new admin, please contact :helpdesk_mail and explain that your account was disabled together with an admin.", [ 'app_name' => config('app.mode'), 'helpdesk_mail' => config('app.support_email') ])</p>
                @elseif ($user->is_admin && $user->organisation_id != null)
                    <p>@lang("Access denied: Your account has been disabled. Please contact your :app_name admin(s) in your organisation.", [ 'app_name' => config('app.mode') ])</p>
                @elseif ($user->is_admin && $user->organisation_id == null)
                    <p>@lang("Access denied: Your account has been disabled. Please contact the :app_name helpdesk via :helpdesk_mail and explain why you need access.", [ 'app_name' => config('app.mode'), 'helpdesk_mail' => config('app.support_email') ])</p>
                @else
                    <p>@lang("Access denied: Your account has been disabled. Please contact your :app_name admin.", [ 'app_name' => config('app.mode') ])</p>
                @endif

                <div class="logout">
                    <form method="post" action="{{ route('logout') }}" class="line-form">
                        @csrf
                        <input type="submit" value="{{ __('Logout') }}"/>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
