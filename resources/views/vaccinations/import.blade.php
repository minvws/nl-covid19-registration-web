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
                {{ __('If you need help, please contact') }} <a href="mailto:helpdesk@brba.nl">helpdesk@brba.nl</a>.
            </p>
            <p class="mb-4">
                <strong>{{ __('Never send CSV files with special personal details via e-mail.') }}</strong> {{ __('This leads to data leaks which need to be reported to the Data Protection Authority.') }}
            </p>

            <form x-ref="form" method="POST" action="{{ route('vaccinations.import') }}"
                x-data="{ state: { status: 'pending' } }"
                x-on:submit.prevent="window.importCsv($refs.form, state.rows, (newState) => {
                    state = newState;
                    if (state.status === 'done') $refs.fileinput.value = '';
                })"
            >
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">

                <template x-if="state.status === 'parse_error'">
                    <div class="ro-content-panel bg-ro-rood-tint2 pb-4 sm:pb-8">
                        <strong>{{ __('The selected file could not be parsed. Please check whether it is a valid CSV file with exactly the correct column headers.') }}</strong>
                    </div>
                </template>
                <template x-if="state.status === 'validation_errors'">
                    <div class="ro-content-panel bg-ro-rood-tint2 pb-4 sm:pb-8">
                        <strong>{{ __('The selected file contains one of more invalid values:') }}</strong>
                        <table>
                            <template x-for="error in state.errors" :key="error">
                            <tr class="border-bottom border-color-ro-grijs-5">
                                <td>{{ __('Row') }} <span x-text="error.row"></span></td>
                                <td x-text="error.key" class="font-bold p-2"></td>
                                <td x-text="error.error"></td>
                            </tr>
                            </template>
                        </table>
                    </div>
                </template>
                <template x-if="state.status === 'failed'">
                    <div class="ro-content-panel bg-ro-rood-tint2 pb-4 sm:pb-8">
                        <strong>{{ __('An error occured during encryption or upload.') }}</strong>
                    </div>
                </template>
                <template x-if="state.status === 'done'">
                    <div class="ro-content-panel bg-ro-groen-tint2 pb-4 sm:pb-8">
                        <strong>{{ __('Import successful') }}</strong>
                    </div>
                </template>
                <div class="ro-content-panel mb-4">
                    <div class="flex justify-end items-end flex-wrap">
                        <div class="flex-auto pb-4 sm:pb-8">
                            <input id="csvfile" type="file" class="w-full"
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                x-ref="fileinput" x-on:change="window.parseCsv($refs.form, (newState) => {
                                    state = newState
                                })"
                            />
                            <span id="csvfile_errors" class="bg-ro-rood-tint2 block mt-2 inline hidden"></span>
                        </div>
                        <x-button x-bind:disabled="state.status !== 'ready'">
                            {{ __('Import') }}
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
