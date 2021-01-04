<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Profile') }}
            </h1>

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                @livewire('profile.update-password-form')
            @endif

            {{-- TODO Button to @if($this->user->is_admin) user @lse @endif registration --}}
        </div>
    </div>
</x-app-layout>
