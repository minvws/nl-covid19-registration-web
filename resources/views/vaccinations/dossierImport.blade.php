<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="flex mb-4 justify-end">
                <h1 class="flex-auto">
                    {{ __('Register vaccination') }}
                </h1>
            </div>

            <form
                id="import-dossier-vaccination"
                class="dossier"
                name="import-dossier-vaccination"
                method="POST" action="{{ route(config('routes.vaccinations').'.dossier.store') }}"
                autocomplete="off"
            >
                @csrf
                <input type="hidden" name="pubkey" id="pubkey" value="{{ config('crypto.pubkey_client') }}">
                <input type="hidden" name="validate_agb_code_route" value="{{ route(config('routes.vaccinations').'.validate') }}">
                <input type="hidden" name="js_detected" id="js_detected" value="0">
                <input type="hidden" name="source" id="source" value="web">
                <input type="hidden" name="row_number" id="row_number" value="">
                <input type="hidden" name="filename" id="filename" value="">
                <input type="hidden" name="vaccinationBatches" id="vaccinationBatches" value="{{ $vaccinationBatches->toJson() }}">
                <input type="hidden" name="vaccineProductNames" id="vaccineProductNames" value="{{ $vaccineProductNames->toJson() }}">
                <input type="hidden" name="type" value="dossier_vaccination">
                @error('pubkey') <span class="text-ro-rood ">{{ $message }}</span>@enderror

                <p class="text-right text-sm text-ro-grijs-7" aria-hidden>* {{ __('required fields') }}</p>
                <div class="ro-content-panel mb-4">

                    <div class="ro-label" id="registration-legend">
                        <strong>{{ __('Qr scannen') }}</strong>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="qr_code">
                            {{ __('QR scan') }}
                        </x-label>
                        <textarea
                                id="qr_code" name="qr_code" class="to-textarea" autocomplete="off"></textarea>
                        @error('qr_code')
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
                        <x-label>
                            {{  __('Naam') }}
                        </x-label>

                        <div id="confirm_name"></div>
                    </div>

                    <div class="ro-label mt-4">
                        <strong>{{ __('Or manual entry') }}</strong>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="dossier_id">
                            {{ __('Dossier ID') }}
                        </x-label>
                        <input
                                id="dossier_id" name="dossier_id" class="to-textarea" autocomplete="off"></input>
                        @error('dossier_id')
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
                            {{  __('Vaccine name') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccine_name" name="vaccine_name" autocomplete="off">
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
                        <x-label for="lot_number">
                            {{  __('Lot number') }}
                        </x-label>
                        <x-input
                            id="lot_number" name="lot_number"
                            type="text" autocomplete="off"/>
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
                        <x-label for="location">
                            {{  __('Location') }}
                        </x-label>
                        <x-input
                            id="location" name="location"
                            type="text" autocomplete="off"/>
                        @error('location')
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
                        <x-label for="vaccination_number">
                            {{ __('Vaccination') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="vaccination_number" name="vaccination_number" autocomplete="off">
                                <option value="1" selected>{{ __('First') }}</option>
                                <option value="2">{{ __('Second') }}</option>
                            </select>
                        </div>
                        @error('vaccination_number')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="date_of_vaccination" >
                            {{ __('Date of injection') }}
                            <x-required class="text-ro-rood" />
                        </x-label>
                        <x-input
                            id="date_of_vaccination" name="date_of_vaccination"
                            type="date" autocomplete="off"
                            pattern="^([0-9]{4})-([0-9]{2})-([0-9]{2})$"
                            x-init="$el.value = new Date();" />
                        @error('date_of_vaccination')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4 ">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden ">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="ro-form-field mt-4">
                        <x-label for="selection_criterion">
                            {{ __('Selection criterion') }}
                        </x-label>
                        <div class="ro-select">
                            <select
                                id="selection_criterion" name="selection_criterion">
                                <option value=""></option>
                                <option value="1">{{ __('Medisch') }}</option>
                                <option value="2">{{ __('Beroeps') }}</option>
                                <option value="3">{{ __('Leeftijd') }}</option>
                            </select>
                        </div>
                        @error('selection_criterion')
                            <span class="flex flex-grow w-full ro-error-panel inline p-4">
                                <span class="flex-2 icon mr-4"></span>
                                <p class="flex-grow text">{{ $message }}</p>
                            </span>
                        @enderror
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text"></p>
                        </span>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <span class="flex flex-grow w-full ro-error-panel inline p-4 hidden " id="submitError">
                            <span class="flex-2 icon mr-4"></span>
                            <p class="flex-grow text">{{ __('The registration of the vaccination failed, please check the information in the form') }}</p>
                        </span>
                        <x-button type="submit" class="ml-4">
                            {{ __('Register') }}
                        </x-button>
                    </div>

            </form>
        </div>
    </div>
</x-app-layout>
