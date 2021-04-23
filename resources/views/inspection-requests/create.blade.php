<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="flex mb-4 justify-end">
                <h1 class="flex-auto">
                    File an inspection request
                </h1>
            </div>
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

                <p class="text-right text-sm text-ro-grijs-7" aria-hidden>* {{ __('required fields') }}</p>

                <div class="ro-content-panel mb-4">
                    <div class="ro-label" id="registration-legend">
                        Filter by
                    </div>
                    <div class="ro-form-field mt-4">
                        <x-label for="vaccine_name">
                            {{  __('Vaccine name') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                    <option />
                                @foreach ($vaccineProductNames as $vaccin)
                                    <option value="{{ $vaccin }}">{{ $vaccin }}</option>
                                    {{ $vaccin }}
                                @endforeach
                            </select>
                        </div>
                        @error('vaccine_name')
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>
                    <div class="ro-form-field mt-4">
                        <x-label for="vaccine_name">
                            {{  __('Lot number') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
                                    <option />
                                @foreach ($vaccinationBatches as $batch)
                                    <option value="{{ $batch->lot_number }}">{{ $batch->lot_number }}</option>
                                    {{ $batch->lot_number }}
                                @endforeach
                            </select>
                        </div>
                        @error('lot_number')
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="note">
                            Reason
                        </x-label>
                        <textarea
                            id="note" name="note" class="to-textarea" autocomplete="off"></textarea>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden " id="submitError">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text">Something went wrong lol</p>
                        </span>
                        <x-button class="ml-4">
                            File a request
                        </x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
