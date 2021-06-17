<x-app-layout>
    <article>

        <div class="inspection-request-view" id="{{ $request->id }}">

            <h1 class="flex-auto">{{__('Inspection request') }}</h1>

            <div>
                <div class="explanation hidden" id="loading">
                    <p>{{ __('Inspection request loading') }}</p>
                </div>
            </div>

            <div>
                <div class="warning hidden" id="no-results">
                    <p>{{ __('Nothing found for this inspection request') }}</p>
                </div>
            </div>

            <div>
                <div class="error hidden" id="failed">
                </div>
            </div>

            <template id="vaccination-template">
                <div class="horizontal-scroll">
                    <table>
                        <thead>
                        <tr>
                            <th>{{ __('Key') }}</th>
                            <th>{{ __('Details') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </template>

            <template id="vaccination-template-row">
                <tr>
                    {{-- Content provided via JavaScript --}}
                    <td class="key"></td>
                    {{-- Content provided via JavaScript --}}
                    <td class="details"></td>
                </tr>
            </template>

            <div class="horizontal-scroll hidden" id="content">
                <table>
                    <thead>
                    <tr>
                        <th>{{ __('Key') }}</th>
                        <th>{{ __('Details') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>ID</td>
                            <td>{{ $request->id }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('Created at') }}</td>
                            <td>{{ $request->created_at }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('Requester') }}</td>
                            <td>{{ $request->requester }}</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Content provided via JavaScript --}}
                <div id="results"></div>
            </div>

            <form method="POST" action="{{ route('inspection-requests.mark', $request->id) }}">
                <div class="explanation">
                    <p>{{ __('Click this button below to mark this inspection request as read. Please note: This will hide this request. You will no longer be able to read it.') }}</p>
                </div>
                @csrf
                <div>
                    <x-required />
                    <input
                        type="checkbox"
                        id="checked_marked"
                        name="checked_marked"
                        aria-describedby="checked_marked_error"
                        required>
                    <label for="checked_marked">{{ __('Yes, I want to mark this request as read') }}</label>
                    <x-input-error for="checked_marked" id="checked_marked_error" />
                </div>
                <button type="submit">{{ __('Mark as read') }}</button>
            </form>

        </div>
    </article>
</x-app-layout>
