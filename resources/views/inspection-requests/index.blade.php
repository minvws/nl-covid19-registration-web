<x-app-layout>
    <article>
        <div>
            <h1 class="flex-auto">Current inspection requests</h1>

            <div class="horizontal-scroll">
                <table>
                    @foreach ($requests as $request)
                        <tr>
                            <td>{{ $request->keyid_client }}</td>
                            <td>{{ $request->response }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </article>
</x-app-layout>
