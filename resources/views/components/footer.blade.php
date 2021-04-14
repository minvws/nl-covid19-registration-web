<footer class="w-full flex justify-center p-2 sm:p-3 mt-3 sm:mt-6 bg-ro-geel h-16 no-print">
    <p class="text-sm">
        {{ __('Version')}}
        {{ App\Http\Kernel::applicationVersion() }}
    </p>
    <p class="text-sm ml-4">
        <a href="{{ route('privacy') }}">Privacyverklaring</a>
    </p>
</footer>
