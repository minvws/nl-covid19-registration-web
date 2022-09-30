<nav class="no-print">
    <div>
        <ul>
            <li>
                <x-nav-link
                    href="{{ route('signup.physician.index') }}" >
                    {{ __('Physician') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link
                    href="{{ route('signup.organisation.index') }}" >
                    {{ __('Organisation') }}
                </x-nav-link>
            </li>
        </ul>
    </div>
</nav>
