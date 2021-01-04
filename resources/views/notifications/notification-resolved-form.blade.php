<div class="flex justify-end mt-4">
    <x-button wire:click="$toggle('confirmingMarkResolved')" wire:loading.attr="disabled">
        {{ __('Mark notification as resolved') }}
    </x-button>
</div>

<x-jet-confirmation-modal wire:model="confirmingMarkResolved">
    <x-slot name="title">
        {{ __('Mark notification as resolved') }}
    </x-slot>

    <x-slot name="content">
        {{ __('Are all issues relating to this registration resolved?') }}
    </x-slot>

    <x-slot name="footer">
        <x-jet-secondary-button wire:click="$toggle('confirmingMarkResolved')" wire:loading.attr="disabled">
            {{ __('Nevermind') }}
        </x-jet-secondary-button>

        <x-jet-danger-button class="ml-2" wire:click="markNotificationRead" wire:loading.attr="disabled">
            {{ __('Mark notification as resolved') }}
        </x-jet-danger-button>
    </x-slot>
</x-jet-confirmation-modal>
