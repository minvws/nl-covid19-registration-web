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

        <template id="notificationCsvRow">
            <tr>
                <td class="field_row text-left"></td>
                <td class="field_reasons text-left"></td>
                <td class="text-right">
                    <input type="checkbox" name="resolved" class="field_resolved">
                </td>
            </tr>
        </template>

        <template id="notificationCsv">
            <div class="ro-content-panel mt-4">
                <p class="font-bold">
                    <span class="registered_at"></span>
                </p>
                <p>
                    {{ __('CSV file') }}: <span class="source_filename"></span>,
                    {{ __('Submitted at') }}:<span class="source_submitted_at"></span>
                </p>
                <p class="mt-4">
                    {{ __('Not all records could be processed from the csv file') }}:
                </p>
                <form method="POST" action="{{ route(config('routes.notifications') .'.markResolved') }}" onchange="updateResolvedIds(this)">
                    @csrf
                    <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                    <div class="mt-4 border-t border-ro-grijs-4">
                        <table class="w-full">
                            <thead>
                                <tr>
                                    <th class="text-left"> {{ __('Row number') }}</th>
                                    <th class="text-left"> {{ __('Reason') }}</th>
                                    <th class="text-right"> {{ __('Resolved') }}</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="flex justify-end mt-4">
                        <x-button>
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
                <form method="POST" action="{{ route(config('routes.notifications') .'.markResolved') }}" onchange="updateResolvedIds(this)">
                    @csrf
                    <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                    <p class="mt-4 notificationBody"></p>
                    
                    <p class="mt-4 border-t border-ro-grijs-4">
                        <input type="checkbox" name="resolved" class="field_resolved mr-4">
                        {{ __('The issues related to this registration have been solved') }}
                    </p>
                    <div class="flex justify-end mt-4">
                        <x-button>
                            {{ __('Mark as resolved') }}
                        </x-button>
                    </div>
                </form>
            </div>
        </template>

        <div id="notificationContainer"></div>
    </div>
    <script>
    function updateResolvedIds(context) {
        let resolvedIdsElement = context.getElementsByClassName("resolvedIds")[0]; 
        resolvedIdsElement.value = "";
        resolvedIds = [];
        Array.from(context.getElementsByClassName('field_resolved')).forEach(function(checkbox) { 
            resolvedIds.push(checkbox.name);
        });
        resolvedIdsElement.value = JSON.stringify(resolvedIds);
    }
    </script>
</x-app-layout>
