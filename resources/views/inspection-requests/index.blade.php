<x-app-layout>
    <div class="flex-grow flex flex-col items-center px-4 pb-4 sm:pb-8">
        <div class="w-full sm:max-w-2xl">
            <div class="flex mb-4 justify-end">
                <h1 class="flex-auto">
                    Current inspection requests
                </h1>
            </div>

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
</x-app-layout>
