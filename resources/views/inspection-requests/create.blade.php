<x-app-layout>
    <section class="form-view">
        <div>
            <h1>File an inspection request</h1>
            <form
                id="inspection-request"
                class="bsn"
                name="inspection-request"
                method="POST" action="{{ route(config('routes.inspection-requests').'.store') }}"
                id="inspection-request" autocomplete="off"
            >
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="requester" id="requester" value="{{ Auth::user()->email }}">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <p class="error hidden" id="submitError">Something went wrong</p>

                <fieldset>
                    <legend id="registration-legend">Filter by</legend>

                    <div>
                        <label for="vaccine_name">{{  __('Vaccine name') }}</label>
                        <div>
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                    <option />
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                            @error('vaccine_name')
                                <p class="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="vaccine_name">{{  __('Lot number') }}</label>
                        <div>
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                    <option />
                                @foreach ($vaccinationBatches as $batch)
                                    <option value="{{ $batch->lot_number }}">{{ $batch->lot_number }}</option>
                                    {{ $batch->lot_number }}
                                @endforeach
                            </select>
                            @error('lot_number')
                                <p clss="error">{{ $message }}</p>
                            @enderror
                            <p class="error hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="note">Reason</label>
                        <textarea id="note" name="note" autocomplete="off"></textarea>
                    </div>
                </fieldset>

                <x-button>File a request</x-button>
            </form>
        </div>
    </section>
</x-app-layout>
