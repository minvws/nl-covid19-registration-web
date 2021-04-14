<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <h1 class="mb-4">
                {{ __('Import vaccinations') }}
            </h1>

            <p class="mb-4">
                {{ __('Use this tool to register many vaccinations at a time using a CSV file. After you\'ve selected a file its format and contents will be validated. If it finds any errors it will notify you with a row number and field name.') }}
            </p>
            <p class="mb-4">
                {{ __('For the CSV file specification and examples, consult the manual:') }} <a href="https://docs.brba.eu/handleidingen" target="_blank" rel="noreferrer">https://docs.brba.eu/handleidingen</a>.
            </p>
            <p class="mb-4">
                {{ __('If you need help, please contact') }} <a href="mailto:{{ config('app.support_email') }}">{{ config('app.support_email') }}</a>.
            </p>
            <p class="mb-4">
                <strong>{{ __('Never send CSV files with special personal details via e-mail.') }}</strong> {{ __('This leads to data leaks which need to be reported to the Data Protection Authority.') }}
            </p>

            <form id="import-vaccination" method="POST" action="{{ route('vaccinations.import') }}">
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="validateAgbCodes" id="validateAgbCodes" value="{{ route('vaccinations.validate') }}">

                <span class="flex flex-grow w-full ro-error-panel inline p-4 parse-error-message">
                    <span class="flex-2 icon mr-4 mb-2"></span>
                    <strong>{{ __('The selected file could not be parsed. Please check whether it is a valid CSV file with exactly the correct column headers.') }}</strong>
                </span>
                <template class="error-row-template">
                    <tr class="border-bottom border-color-ro-grijs-5 p-4">
                        <td class="font-semibold w-14"><span class="error-row"></span></td>
                        <td class="error_key w-32"></td>
                        <td class="error-message text-left"></td>
                    </tr>
                </template>

                <div class="flex-2 p-2 pl-4">
                    <input type="checkbox" id="allow_agb_code" name="allow_agb_code" class="mr-4">
                    {{ __('Yes, enter this AGB code') }} {{ config('app.name') }}
                </div>
                
                <div class="validation-errors-message">
                    <span class="flex flex-grow w-full ro-error-panel inline p-4">
                        <span class="flex-2 icon mr-4"></span>
                        <strong>{{ __('The selected file contains one of more invalid values:') }}</strong>
                    </span>
                    <span class="flex flex-grow w-full ro-error-panel inline p-4">
                        <table class="w-full table-auto">
                            <thead>
                                <tr>
                                    <th class="text-left w-14"> {{ __('Row') }}</th>
                                    <th class="text-left w-14"> {{ __('Field') }}</th>
                                    <th class="text-left"> {{ __('Reason') }}</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </span>
                </div>
                <div class="ro-success-panel flex justify-center bg-ro-groen-tint2 p-4 successfull-message">
                    <div class="flex flex-grow w-full max-w-4xl space-x-4">
                        <span class="flex-2 icon"></span>
                        <p class="flex-grow pt-1">
                            {{ __('Import successful') }}
                        </p>
                    </div>
                </div>
                <div class="validation-loading-message">
                    <div class="ro-content-panel bg-ro-donkergeel-tint2 p-4">
                        {{ __('Validation in progress') }}
                    </div>
                </div>
                <div class="loading-message">
                    <div class="ro-content-panel bg-ro-donkergeel-tint2 p-4">
                        {{ __('Importing in progress') }}
                        <span id="loading-progress">0</span>%
                    </div>
                </div>

                <div class="flex flex-grow w-full ro-error-panel inline p-4 failed-message">
                    <span class="flex-2 icon mr-4"></span>
                    <strong>{{ __('Import failed') }}</strong>
                </div>

                <div class="ro-content-panel mb-4">
                    <div class="flex justify-end items-end flex-wrap">
                        <div class="flex-auto pb-4 sm:pb-8">
                            <input 
                                id="csvfile"
                                type="file"
                                class="w-full"
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"/>
                            <span id="csvfile_errors" class="bg-ro-rood-tint2 block mt-2 inline hidden"></span>
                        </div>
                        <x-button disabled class="import-button">
                            {{ __('Import') }}
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
