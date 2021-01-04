<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1>
                {{ __('Notifications') }}
            </h1>
            <p class="mt-4">
                {{ __('Notifications mean that data you have entered could not be validated in one way or another. When you mark a notification as resolved, we assume all issues relating to corresponding registration have been solved.') }}
            </p>
            <p class="mt-4 mb-4 font-bold">
                {{ __('If you do not know how to resolve an issue, please contact a supervisor.') }}
            </p>

        @php
            $first = true;
            /** @var \App\Models\UserNotification $notification */
        @endphp
        @foreach($notifications as $notification)
        <div class="ro-content-panel mt-4">
            <p class="font-bold">
                {{ $notification->registered_at }}
            </p>
            <p class="mt-4">
                {{ $notification->message }}
            </p>
            @livewire('notification-resolved-form', ['notification' => $notification])
        </div>
        @php $first = false; @endphp
        @endforeach
    </div>
</x-app-layout>
