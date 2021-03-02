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
                {{ __('Correct the records from the notifications and re-enter them') }}
            </p>
            <p class="mt-4 mb-4 font-bold">
                {{ __('If you do not know how to resolve an issue, please contact a supervisor.') }}
            </p>

            <template id="notificationCsvRow">
                <tr>
                    <td class="text-left">
                        <input type="checkbox" name="resolved" class="field_resolved">
                    </td>
                    <td class="field_row text-left"></td>
                    <td class="field_reasons text-left"></td>
                </tr>
            </template>

            <template id="notificationCsv">
                <div class="ro-content-panel mt-4">
                    <p class="font-bold">
                        <span class="registered_at"></span>
                    </p>
                    <p>
                        {{ __('CSV file') }}: <span class="source_filename ml-2"></span> 
                    </p>
                    <p>
                        {{ __('Submitted at') }}:<span class="source_submitted_at ml-2"></span>
                    </p>
                    <p class="mt-4">
                        {{ __('Not all records could be processed from the csv file') }}: <a href="{{ route(config('routes.vaccinations').'.import') }}" target="_blank">{{ __('Import CSV') }}</a>
                    </p>

                    <form method="POST" action="{{ route(config('routes.notifications') .'.markResolved') }}">
                        @csrf

                        <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                        <div class="mt-4 border-t border-ro-grijs-4">
                            <table class="w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left"> <input type="checkbox" name="resolveAll" /></th>
                                        <th class="text-left"> {{ __('Row number') }}</th>
                                        <th class="text-left"> {{ __('Reason') }}</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        @error('resolvedIds')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text">__('No data provided')</p>
                        </span>
                        <div class="flex justify-end mt-4">
                            <x-button disabled>
                                {{ __('Mark selected as resolved') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </template>

            <template id="notification">
                <div class="ro-content-panel mt-4">
                    <p class="font-bold">
                        <span class="registered_at"></span>
                    </p>
                    <p class="mt-4">
                        {{ __('Not all records could be processed from the vaccination registration') }}: <a href="{{ route(config('routes.vaccinations').'.create') }}" target="_blank">{{ __('Register vaccination') }}</a>
                    </p>
                    <form method="POST" action="{{ route(config('routes.notifications') .'.markResolved') }}">
                        @csrf
                        <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                        <p class="mt-4 notificationBody"></p>
                        
                        <p class="mt-4 border-t border-ro-grijs-4">
                            <input type="checkbox" name="resolved" class="field_resolved mr-4">
                            {{ __('The issues related to this registration have been solved') }}
                        </p>
                        @error('resolvedIds')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <div class="flex justify-end mt-4">
                            <x-button disabled>
                                {{ __('Mark as resolved') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </template>

        <div class="hidden" id="loading">
            <div class="ro-content-panel bg-ro-donkergeel-tint2 p-4">
                {{ __('Notifications loading') }}
            </div>
        </div>
        <div id="notificationContainer"></div>
    </div>
</x-app-layout>
