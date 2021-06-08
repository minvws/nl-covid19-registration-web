<x-app-layout>
    <article>

        <div class="audit-request-view" id="{{ $request->id }}">

            <h1>{{__('Audit request') }}</h1>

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
                <div class="warning hidden" id="processing">
                    <p>{{ __('Inspection request is currently being processed, try again later') }}</p>
                </div>
            </div>

            <div>
                <div class="warning hidden" id="aggregate-processing">
                    <p>{{ __('The aggregate data is not available yet, try again later') }}</p>
                </div>
            </div>

            <div>
                <div class="error hidden" id="failed">
                </div>
            </div>

            <template id="audit-template-row">
                <tr>
                    {{-- Content provided via JavaScript --}}
                    <td class="created_at"></td>
                    <td class="user_role"></td>
                    <td class="action_code"></td>
                    <td class="event_code"></td>
                    <td class="activity"></td>
                    <td class="failed"></td>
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
                        <tr>
                            <td>{{ __('Type') }}</td>
                            <td>{{ $request->request_type }}</td>
                        </tr>
                    </tbody>
                </table>

                
                <template id="event-row-template">
                    <tr>
                        <td class="event-code"></td>
                        <td class="action-code"></td>
                        <td class="count">0</td>
                        <td class="failed-count">0</td>
                    </tr>
                </template>

                <h1 class="flex-auto">{{__('Aggregatie') }}:</h1>
                <div id="aggregate"></div>
                <template id="aggregate-template">
                    <h4 class="registrant-email"></h4>
                    <div class="horizontal-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ __('Event') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Failed amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </template>

                <div id="results-container" class="hidden">
                    
                    <h1 class="flex-auto"><span id="page-result-amount"></span> {{__('Results') }}:</h1>

                    <div class="button-container">
                        <div>
                            <label for="action">{{  __('Action') }}</label>
                            <div>
                                <select name="action" id="audit-action-filter" >
                                    <option value=""></option>
                                    <option value="CREATE">CREATE</option>
                                    <option value="READ">READ</option>
                                    <option value="UPDATE">UPDATE</option>
                                    <option value="DELETE">DELETE</option>
                                    <option value="EXECUTE">EXECUTE</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="event">{{  __('Event') }}</label>
                            <div>
                                <select name="event" id="audit-event-filter">
                                    <option value=""></option>
                                    <option value="010001">010001 - Inzage BSN bij SBV-Z</option>
                                    <option value="010002">010002 - Aanmaken dossier</option>
                                    <option value="010003">010003 - Registratie vaccinatie</option>
                                    <option value="030001">030001 - Inzage eerdere vaccinatie</option>
                                    <option value="020001">020001 - Inzage dossier door gevaccineerde</option>
                                    <option value="020002">020002 - Inzage dossier door direct behandelaar</option>
                                    <option value="020003">020003 - Inzage dossier door verantwoordelijke</option>
                                    <option value="020012">020012 - Inzage aggregaat-data door behandelaar</option>
                                    <option value="020013">020013 - Inzage aggregaat-data door verantwoordelijke</option>
                                    <option value="050001">050001 - Export naar RIVM</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="role">{{  __('Role') }}</label>
                            <div>
                                <select name="role" id="audit-role-filter">
                                    <option value=""></option>
                                    <option value="05">05 - Zorgprofessional</option>
                                    <option value="06">06 - Indirecte zorgprofessional</option>
                                    <option value="07">07 - Ondersteunde zorgpartij</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="horizontal-scroll sticky-header">
                        <table class="condensed" id="results">
                            <thead>
                                <tr>
                                    <th >{{ __('Created at') }}</th>
                                    <th>{{ __('Rol') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Event') }}</th>
                                    <th>{{ __('Activity') }}</th>
                                    <th>{{ __('Failed') }}</th>
                                </tr>
                            </thead>
                            {{-- Content provided via JavaScript --}}
                            <tbody></tbody>
                        </table>
                    </div>

                    <div class="horizontal-scroll sticky-header">
                        <table class="condensed hidden" id="filter-results">
                            <thead>
                                <tr>
                                    <th >{{ __('Created at') }}</th>
                                    <th>{{ __('Rol') }}</th>
                                    <th>{{ __('Action') }}</th>
                                    <th>{{ __('Event') }}</th>
                                    <th>{{ __('Activity') }}</th>
                                    <th>{{ __('Failed') }}</th>
                                </tr>
                            </thead>
                            {{-- Content provided via JavaScript --}}
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- More pages, each page is another audit trail request  --}}
            <div class="button-container">
                @if ($request->parent)
                    <a href="{{ route('audit-trail-request.view', $request->parent->id) }}" class="button secondary"> 1 </a>

                    @foreach ($request->parent->children as $page)
                        <a href="{{ route('audit-trail-request.view', $page->id) }}" class="button secondary"> {{ $loop->index + 2 }} </a>
                    @endforeach

                @else
                    <a href="{{ route('audit-trail-request.view', $request->id) }}" class="button secondary"> 1 </a>

                    @foreach ($request->children as $page)
                        <a href="{{ route('audit-trail-request.view', $page->id) }}" class="button secondary"> {{ $loop->index + 2 }} </a>
                    @endforeach
                @endif
            </div>
            <div id="audit-more-results">
                <h1>{{ __('Request more pages') }}</h1>

                @if ($request->response && $request->request_type != "organisation")
                    <form action="{{ route('audit-trail-request.request-page') }}" method="POST">
                        <div class="explanation">
                            <p>{{ __('Click this button below to request more pages. Please note: This action will create another inspection request.') }}</p>
                        </div>
                        @csrf
                        <input
                            name="uuid"
                            type="hidden"
                            value="{{ $request->parent_id ? $request->parent_id : $request->id }}"/>
                        <div>
                            <x-required />
                            <input
                                type="checkbox"
                                id="checked_pages"
                                name="checked_pages"
                                aria-describedby="checked_pages_error"
                                required>
                            <label for="checked_pages">{{ __('Yes, I want to request more pages and I understand this will create another inspection request') }}</label>
                            <x-input-error for="checked_pages" id="checked_pages_error" />
                        </div>
                        <button class="secondary">Meer pagina's aanvragen</button>
                    </form>
                @endif
            </div>

            @if ($extraPages->count() > 0)
                <h1>Extra aangevraagde pagina's</h1>
                <div class="horizontal-scroll sticky-header">
                    <table class="condensed">
                        <thead>
                            <tr>
                                <th >{{ __('Created at') }}</th>
                                <th>{{ __('Pagina') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($extraPages as $extraPage)
                                <tr>
                                    <td>{{ $extraPage->created_at }}</td>
                                    <td>{{ $loop->index + 2 }}</td>
                                    <td>{{ __('Requested & being processed.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <h1>Legenda event codes</h1>
            <div class="horizontal-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Event</tha>
                            <th>Omschrijving</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>010001</td>
                            <td>Inzage bsn bij SBV-Z</td>
                        </tr>
                        <tr>
                            <td>010002</td>
                            <td>Aanmaken Dossier</td>
                        </tr>
                        <tr>
                            <td>010003</td>
                            <td>Registratie vaccinatie</td>
                        </tr>
                        <tr>
                            <td>030001</td>
                            <td>Inzage eerdere vaccinatie</td>
                        </tr>
                        <tr>
                            <td>020001</td>
                            <td>Inzage dossier door gevaccineerde</td>
                        </tr>
                        <tr>
                            <td>020002</td>
                            <td>Inzage dossier door direct behandelaar</td>
                        </tr>
                        <tr>
                            <td>020003</td>
                            <td>Inzage dossier door verantwoordelijke</td>
                        </tr>
                        <tr>
                            <td>020012</td>
                            <td>Inzage aggregaat-data door behandelaar</td>
                        </tr>
                        <tr>
                            <td>020013</td>
                            <td>Inzage aggregaat-data door verantwoordelijke</td>
                        </tr>
                        <tr>
                            <td>050001</td>
                            <td>Export naar RIVM</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('audit-trail-request.markRead', $request->id) }}">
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