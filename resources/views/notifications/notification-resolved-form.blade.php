<x-jet-action-section>
    <x-slot name="title">
        {{ __('Please make sure this issue is resolved') }}
    </x-slot>

    <x-slot name="description">
        {{ __('If you do not know how to resolve this issue, please contact a supervisor.') }}
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl text-sm text-gray-600">
            {{ __('Once a notification is marked as resolved, we assume all issues relating to this notification have been solved.') }}
        </div>

        <div class="mt-5 text-right">
            <x-jet-danger-button wire:click="$toggle('confirmingMarkResolved')" wire:loading.attr="disabled">
                {{ __('Mark notification as resolved') }}
            </x-jet-danger-button>
        </div>

        <!-- Delete Market Confirmation Modal -->
        <x-jet-confirmation-modal wire:model="confirmingMarkResolved">
            <x-slot name="title">
                {{ __('Mark notification as resolved') }}
            </x-slot>

            <x-slot name="content">
                {{ __('Once a notification is marked as resolved, we assume all issues relating to this notification have been solved.') }}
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
    </x-slot>
</x-jet-action-section>
