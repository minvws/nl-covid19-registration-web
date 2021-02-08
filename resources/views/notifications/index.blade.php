<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1>
                {{ __('Notifications') }}
            </h1>
            <p class="mt-4">
                {{ __('Notifications mean that data you have entered could not be validated. When you mark a notification as resolved, we assume all issues relating to corresponding registration have been solved.') }}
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
                {{ $notification->getLocalizedRegisteredAt() }}
            </p>
            <p class="mt-4">
                <table>
                @foreach(json_decode($notification->message) as $field => $message)
                    <tr>
                        <td>{{ __($field) }}</td>
                        <td>{{ $field === 'message' ? __($message) : $message }}</td>
                    </tr>
                @endforeach
                </table>
            </p>
            <form method="POST" action="{{
                route(config('routes.notifications').".markRead", ['notification' => $notification])
            }}" class="mt-4 border-t border-ro-grijs-4">
                @csrf
                @php
                $input_id = 'read-confirmed-'.$notification->id
                @endphp
                <div class="flex items-center mt-4">
                    <input type="checkbox"
                        name="confirmed" id="{{ $input_id }}"
                        onchange="toggleNotificationReadConfirmed(event)"
                    > <label for="{{ $input_id }}" class="leading-tight ml-4">
                            {{ __('The issues related to this registration have been solved') }}
                    </label>
                </div>
                <div class="flex justify-end mt-4">
                    <x-button disabled>
                        {{ __('Mark as resolved') }}
                    </x-button>
                </div>
            </form>
        </div>
        @php $first = false; @endphp
        @endforeach
    </div>
</x-app-layout>
