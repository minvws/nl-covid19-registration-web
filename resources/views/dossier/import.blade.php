<x-app-layout>
    <article>
        <div>
            <h1>{{ __('Import dossiers') }}</h1>

            <p>
                {{ __('Use this tool to register many vaccinations at a time using a CSV file. After you\'ve selected a file its format and contents will be validated. If it finds any errors it will notify you with a row number and field name.') }}
            </p>

            @if (!empty(config('app.documentation_link')))
            <p>{{ __('For additional information you can refer to the manual or the example csv file:') }}</p>
            @else
            <p>{{ __('For additional information you can refer to the example csv file:') }}</p>
            @endif
            <ul>
                @if (!empty(config('app.documentation_link')))
                <li><a href="{{config('app.documentation_link')}}" target="_blank" rel="noreferrer">{{ __('Read manual (page 6: Import csv') }}</a></li>
                @endif
                <li><a href="/examples/voorbeeld-dossiers.csv">{{ __('Download the example csv file') }}</a></li>
            </ul>

            <p>
                {{ __('If you need help, please contact') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a>.
            </p>
            <p class="warning">
                <span>{{ __('Warning') }}:</span>
                <strong>{{ __('Never send CSV files with special personal details via e-mail.') }}</strong> {{ __('This leads to data leaks which need to be reported to the Data Protection Authority.') }}
            </p>

            <form class="horizontal-view" id="import-dossier-csv" method="POST" action="{{ route('dossier.import') }}"
                  data-vaccination-numbers-available="{{ implode(',', range(0, config('vaccination-numbers.available'))) }}"
                  data-vaccination-booster-numbers-available="{{ implode(',', range(1, config('vaccination-numbers.boosters_available'))) }}">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.frontend_pubkey') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="validateAgbCodes" id="validateAgbCodes" value="{{ route('vaccinations.validate') }}">

                {{-- Controlled via JavaScript --}}
                <p class="explanation hidden" id="csv-explanation"></p>
                <p class="confirmation hidden" id="csv-confirmation"></p>
                <div class="error hidden" id="csv-error"></div>
                <template id="error-table-template">
                    <p>{{ __('The selected file contains one or more errors:') }}</p>
                    <div class="horizontal-scroll">
                        <table>
                            <caption>{{ __('Dossier import errors') }}</caption>
                            <tbody>
                                <tr>
                                    <th scope="col">{{ __('Row') }}</th>
                                    <th scope="col">{{ __('Field') }}</th>
                                    <th scope="col">{{ __('Reason') }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </template>
                <template id="error-row-template">
                    <tr></tr>
                </template>

                <div>
                    <label for="csvfile">{{ __('Import file') }}</label>
                    <input
                    id="csvfile"
                    type="file"
                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"/>
                </div>

                <div class="checkbox">
                    <input type="checkbox" id="allow_agb_code" name="allow_agb_code">
                    <label for="allow_agb_code">
                        {{ __('Yes, enter this AGB code') }} {{ config('app.name') }}
                    </label>
                </div>

                <x-button disabled>{{ __('Import') }}</x-button>
            </form>
        </div>
    </article>
</x-app-layout>
