<x-app-layout>
    @includeFirst(['page.welcome-' . strtolower(config('app.mode')), 'page.welcome'])
</x-app-layout>
