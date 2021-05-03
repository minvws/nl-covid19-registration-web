<x-app-layout>
    <article>
        <div>
            <h1>{{ __('Import vaccinations') }}</h1>

            <p>
                {{ __('Use this tool to register many vaccinations at a time using a CSV file. After you\'ve selected a file its format and contents will be validated. If it finds any errors it will notify you with a row number and field name.') }}
            </p>
            <p>
                {{ __('For the CSV file specification and examples, consult the manual:') }} <a href="{{config('app.documentation_link')}}" target="_blank" rel="noreferrer">{{config('app.documentation_link')}}</a>.
            </p>
            <p>
                {{ __('If you need help, please contact') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a>.
            </p>
            <p class="warning">
                <strong>{{ __('Never send CSV files with special personal details via e-mail.') }}</strong> {{ __('This leads to data leaks which need to be reported to the Data Protection Authority.') }}
            </p>

            <form id="import-vaccination" method="POST" action="{{ route('vaccinations.import') }}">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="validateAgbCodes" id="validateAgbCodes" value="{{ route('vaccinations.validate') }}">

                {{-- Controlled via JavaScript --}}
                <div class="error hidden" id="csv-error"></div>
                <p class="explanation hidden" id="csv-explanation"></p>
                <p class="confirmation hidden" id="csv-confirmation"></p>
                <template id="error-table-template">
                    <p>{{ __('The selected file contains one or more errors:') }}</p>
                    <div class="horizontal-scroll">
                        <table>
                            <tbody>
                                <tr>
                                    <th>{{ __('Row') }}</th>
                                    <th>{{ __('Field') }}</th>
                                    <th>{{ __('Reason') }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </template>
                <template id="error-row-template">
                    <tr></tr>
                </template>

                <label for="csvfile">Importeer bestand</label>
                <input
                    id="csvfile"
                    type="file"
                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"/>

                <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                <label for="allow_agb_code">
                    {{ __('Yes, enter this AGB code') }} {{ config('app.name') }}
                </label>

                <x-button disabled>{{ __('Import') }}</x-button>
            </form>
        </div>
    </article>
</x-app-layout>
