<footer class="w-full flex justify-center p-2 sm:p-3 mt-3 sm:mt-6 bg-ro-geel h-16">
    <p class="text-sm">
        {{ __('Version')}}
        {{ App\Http\Kernel::applicationVersion() }}
    </p>
    @auth
        <p class="text-sm ml-4">
            <a href="{{ route('privacy') }}">Privacyverklaring</a>
        </p>
    @endauth
</footer>
