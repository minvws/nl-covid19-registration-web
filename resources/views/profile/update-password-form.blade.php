<x-form-section submit="updatePassword">
    <x-slot name="title">
        {{ __('Update Password') }}
    </x-slot>

    <x-slot name="form">
        <div class="ro-form-field">
            <x-label for="current_password">{{ __('Current Password') }}</x-label>
            <x-input id="current_password" type="password" wire:model.defer="state.current_password" autocomplete="current-password" />
            <x-input-error for="current_password" />
        </div>

        <div class="ro-form-field mt-4">
            <x-label for="password">{{ __('New Password') }}</x-label>
            <x-input id="password" type="password" wire:model.defer="state.password" autocomplete="new-password" />
            <x-input-error for="password" />
        </div>

        <div class="ro-form-field mt-4">
            <x-label for="password_confirmation">{{ __('Confirm Password') }}</x-label>
            <x-input id="password_confirmation" type="password" wire:model.defer="state.password_confirmation" autocomplete="new-password" />
            <x-input-error for="password_confirmation" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-action-message on="saved">
            {{ __('Saved.') }}
        </x-jet-action-message>

        <x-button cypress-tag="save_btn" class="ml-4">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
