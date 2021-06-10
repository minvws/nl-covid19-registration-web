<x-app-layout>
    <article>
        <div>
            <h1 class="flex-auto">{{ __('Inspection requests') }}</h1>

            <a href="{{ route(config('routes.inspection-requests').'.create') }}" class="button no-print">
                {{ __('Create inspection request') }}
            </a>

            <div class="horizontal-scroll">
                <table>
                    <thead>
                    <tr>
                    <th>{{ __('ID') }}</th>
                        <th>{{ __('Created at') }}</th>
                        <th>{{ __('Updated at') }}</th>
                        <th>{{ __('Resolved') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($requests as $request)
                        <tr>
                            <td>
                            @if ($request->response)
                                <a href="{{ route('inspection-requests.view', $request->id) }}"> {{ $request->id }} </a>
                            @endif
                            </th>
                            <td>{{ $request->created_at }}</th>
                            <td>{{ $request->updated_at }}</th>
                            <td>{{ $request->response ? __('Yes') : __('No') }}</th>
                        </tr>
                    @empty
                    <tr> <td>{{ __('No results found')}}</td><td></td><td></td><td></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </article>
</x-app-layout>
