<section
    id="idleWarning"
    role="alert"
    aria-live="polite"
    class="hidden warning no-print"
    role="group"
    aria-label="{{ __('Warning') }}"
>
    <div>
        <span>{{ __('Warning') }}:</span>
        <p>
            {{ __('You will be logged out automatically in :seconds seconds.', ['seconds' => config('frontend.idle_countdown')]) }}
        </p>
        <div>
            <button>{{ __('Cancel logout') }}</button>
            <progress value="0" max="{{ config('frontend.idle_countdown') }}" id="progressBar"></progress>
        </div>
    </div>
</section>
