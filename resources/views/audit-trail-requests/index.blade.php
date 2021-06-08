<x-app-layout>
    <article>
        <div>
            <h1 class="flex-auto">{{ __('Request logdata') }}</h1>

            <p>
                {{ __('Use this tool to request logdata from persons (Using BSN and surname) or request logdata from registrants')  }}
            </p>
            <form method="POST" action="{{ route('audit-trail-request.store-organisation-request') }}" class="line-form">
                @csrf
                <div class="button-container">
                    <a href="{{ route('audit-trail-request.create-person-request') }}" class="button">{{ __('Request personal logdata') }}</a>
                    <a href="{{ route('audit-trail-request.create-registrant-request') }}" class="button">{{ __('Request registrant logdata') }}</a>
                    <button type="submit">{{ __('Request organisation logdata') }}</button>
                </div>
            </form>

            <div class="horizontal-scroll">
                <table>
                    <thead>
                    <tr>
                    <th>{{ __('ID') }}</th>
                        <th>{{ __('Created at') }}</th>
                        <th>{{ __('Updated at') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Resolved') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($requests as $request)
                        <tr>
                            <td>
                            @if ($request->response)
                                <a href="{{ route('audit-trail-request.view', $request->id) }}"> {{ $request->id }} </a>
                            @endif
                            </th>
                            <td>{{ $request->created_at }}</th>
                            <td>{{ $request->updated_at }}</th>
                            <td>{{ $request->request_type }}</th>
                            <td>{{ $request->response ? __('Yes') : __('No') }}</th>
                        </tr>
                    @empty
                    <tr> <td>{{ __('No results found')}}</td><td></td><td></td><td></td><td></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </article>
</x-app-layout>