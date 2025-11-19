<x-app-layout>
    <section class="layout-form">
        <div>
            <h1>{{ __('Notifications') }}</h1>

            <p>{{ __('Notifications mean that data you have entered could not be validated. When you mark a notification as resolved, we assume all issues relating to corresponding registration have been solved.') }}</p>

            <p>{{ __('Correct the records from the notifications and re-enter them') }}</p>

            <p>{{ __('If you do not know how to resolve an issue, please contact a supervisor.') }}</p>

            <div class="hidden explanation" id="loading">
                <span>{{ __('Explanation') }}:</span>
                <p>{{ __('Notifications loading') }}</p>
            </div>

            <h3 id="myNotificationHeader" tabindex="-1">{{ __('My notifications') }}</h3>
            {{-- Content provided via JavaScript --}}
            <div id="myNotificationContainer">
                <p class="hidden confirmation" role="group">
                    <span>{{ __('Confirmation') }}:</span>
                    {{ __('No new notifications') }}
                </p>
            </div>

            <h3 id="notificationHeader" tabindex="-1">{{ __('Colleague notifications') }}</h3>
            {{-- Content provided via JavaScript --}}
            <div id="notificationContainer">
                <p class="hidden confirmation" role="group">
                    <span>{{ __('Confirmation') }}:</span>
                    {{ __('No new notifications') }}
                </p>
            </div>
        </div>
    </section>

    <template id="notification-entry">
        <p>
            <span class="key"></span>:
            <span class="message"></span>
        </p>
    </template>

    <template id="notification">
        <form method="POST" class="line-form" action="{{ route('notifications.markResolved') }}">
            @csrf
            <div class="warning" role="group" aria-label="{{ __('warning') }}">
                {{-- Content provided via JavaScript --}}
                <h2 class="registered_at"></h2>

                {{-- Content provided via JavaScript --}}
                <span class="nota-bene">{{ __('Registrator') }}: <span class="user_name"></span></span>

                <p>
                    {{ __('Not all records could be processed from the vaccination registration') }}:
                    <a href="{{ route('vaccinations.create') }}" target="_blank">
                        {{ __('Register vaccination') }}
                    </a>.
                </p>

                {{-- Content provided via JavaScript --}}
                <p class="notificationBody"></p>

                {{-- Content provided via JavaScript --}}
                <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                @error('resolvedIds')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="required checkbox">
                    <x-required />
                    <input class="field_resolved" id="resolved-checkbox" type="checkbox" name="resolved">
                    <label class="field_resolved_label" for="resolved-checkbox">{{ __('The issues related to this registration have been solved') }}</label>
                </div>

                <x-button disabled>{{ __('Mark as resolved') }}</x-button>
            </div>
        </form>
    </template>

    <template id="notificationCsvRow">
        <tr>
            <td><input type="checkbox" name="resolved" class="field_resolved"></td>
            {{-- Content provided via JavaScript --}}
            <td class="field_row"></td>
            {{-- Content provided via JavaScript --}}
            <td class="field_reasons"></td>
        </tr>
    </template>

    <template id="notificationCsv">
        <form method="POST" class="line-form" action="{{ route('notifications.markResolved') }}">
            @csrf
            <div class="warning" role="group" aria-label="{{ __('warning') }}">
                {{-- Content provided via JavaScript --}}
                <h2 class="registered_at"></h2>

                {{-- Content provided via JavaScript --}}
                <span class="nota-bene">{{ __('Registrator') }}: <span class="user_name"></span></span>

                {{-- Content provided via JavaScript --}}
                <p>{{ __('CSV file') }}: <strong class="source_filename"></strong></p>

                {{-- Content provided via JavaScript --}}
                <p>{{ __('Submitted at') }}: <strong class="source_submitted_at"></strong></p>

                @if(config('app.feat_vaccination_import') || config('app.feat_dossier_import'))
                <p>
                    {{ __('Not all records could be processed from the csv file') }}:
                    <a href="{{ route('vaccinations.import') }}"
                       @if(config('app.feat_dossier_import')) data-csv-dossier-link="{{ route('dossier.import') }}" @endif
                       class="import_link" target="_blank">
                        {{ __('Import CSV') }}
                    </a>.
                </p>
                @endif

                <div class="horizontal-scroll">
                    <table>
                        <caption>
                            Notifications
                            <span class="visually-hidden">, {{ __('checkbox in column 1 row 1 selects all rows') }}</span></caption>
                        <thead>
                            <tr>
                                <th scope="col">
                                    <span class="visually-hidden">{{ __('Resolved') }}</span>
                                    <input type="checkbox" name="resolveAll" />
                                </th>
                                <th scope="col">{{ __('Row number') }}</th>
                                <th scope="col">{{ __('Reason') }}</th>
                            </tr>
                        </thead>
                        {{-- Content provided via JavaScript --}}
                        <tbody></tbody>
                    </table>
                </div>

                {{-- Content provided via JavaScript --}}
                <input type="hidden" name="resolvedIds" class="resolvedIds" value="">
                @error('resolvedIds')
                    <p class="error">{{ $message }}</p>
                @enderror

                <x-button disabled>{{ __('Mark selected as resolved') }}</x-button>
            </div>
        </form>
    </template>
</x-app-layout>
