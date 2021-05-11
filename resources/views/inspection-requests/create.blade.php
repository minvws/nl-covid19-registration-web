<x-app-layout>
    <section class="form-view">
        <div>
            <h1>File an inspection request</h1>
            <form
                class="horizontal-view"
                id="inspection-request"
                name="inspection-request"
                method="POST"
                action="{{ route(config('routes.inspection-requests').'.store') }}"
                autocomplete="off"
            >
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="requester" id="requester" value="{{ Auth::user()->email }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <p class="error hidden" id="submitError">Something went wrong</p>

                <fieldset>
                    <legend>Filter by</legend>

                    <div>
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <select
                                id="vaccine_name"
                                name="vaccine_name"
                                aria-describedby="vaccine_name_error"
                            >
                                <option />
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="vaccine_name" id="vaccine_name_error" />
                        </div>
                    </div>

                    <div>
                        <label for="lot_number">{{  __('Lot number') }}</label>
                        <div>
                            <select
                                id="lot_number"
                                name="lot_number"
                                aria-describedby="lot_number_error"
                            >
                                <option />
                                @foreach ($vaccinationBatches as $batch)
                                    <option value="{{ $batch->lot_number }}">{{ $batch->lot_number }}</option>
                                @endforeach
                            </select>
                            <x-input-error for="lot_number" id="lot_number_error" />
                        </div>
                    </div>
                </fieldset>

                <div>
                    <label for="note">Reason</label>
                    <div>
                        <textarea id="note" name="note" aria-describedby="note_error"></textarea>
                        <x-input-error for="note" id="note_error" />
                    </div>
                </div>

                <x-button>File a request</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
