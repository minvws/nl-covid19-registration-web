<x-app-layout>
    @includeFirst(['page.welcome-' . strtolower(config('app.mode'))])
</x-app-layout>
