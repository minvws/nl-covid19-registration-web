<div
    id="idleWarning"
    role="alert"
    aria-live="polite"
    class="hidden ro-feedback-panel flex justify-center px-4 bg-ro-donkergeel-tint2"
>
    <div class="flex flex-grow w-full max-w-4xl space-x-4 items-center">
        <p class="flex-grow">
            {{ __('You will be logged out automatically in :seconds seconds.', ['seconds' => config('frontend.idle_countdown')]) }}
        </p>
        <div class="flex flex-col space-y-2 items-center">
            <a href="#" onclick="event.preventDefault(); window.resetLogoutTimeout();">
                {{ __('Cancel logout') }}
            </a>
            <progress value="0" max="{{ config('frontend.idle_countdown') }}" id="progressBar" class="h-4"></progress>
        </div>
    </div>
</div>
