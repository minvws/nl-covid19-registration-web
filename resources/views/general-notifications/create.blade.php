<x-app-layout>
    <section class="form-view">
        <div>
            <h1>{{ $notification ? __('Update general notification') : __('Create general notification') }}</h1>

            <form
                method="POST"
                action="{{ $notification ? route('general-notifications.update', $notification?->id) : route('general-notifications.store') }}"
                autocomplete="off"
                class="horizontal-view help"
            >
                @method($notification ? 'PUT' : 'POST')
                <fieldset>
                    <legend>{{__('General notification') }}</legend>
                    <div>
                        <label for="title">{{ __('Title') }}</label>
                        <div>
                            <input
                                id="title"
                                name="title"
                                type="text"
                                required
                                autofocus
                                aria-describedby="title_error"
                                value="{{ old('title', $notification?->title) }}"
                            />
                            <x-input-error for="title" id="title_error" />
                        </div>
                    </div>

                    <div>
                        <label for="description">{{  __('Description') }}</label>
                        <div>
                            <textarea id="description" name="description" rows="4" required>{{ old('description', $notification?->description) }}</textarea>
                            <x-input-error for="description" id="description_error" />
                        </div>
                    </div>

                    <div class="grouped-choice-list">
                        <label>{{  __('Category') }}</label>
                        <x-input-error for="category" id="category" />
                        <div>
                            @foreach(\App\Models\GeneralNotification::possibleCategories() as $value => $text)
                                <div>
                                    <input type="radio" id="category_{{ $value }}" name="category" value="{{ $value }}" {{ old('category', $notification?->category) === $value ? 'checked' : '' }}>
                                    <label for="category_{{ $value }}">{{ $text }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grouped-choice-list">
                        <label>{{  __('Notification type') }}</label>
                        <x-input-error for="notification_class" id="notification_class" />
                        <div>
                            @foreach(\App\Models\GeneralNotification::possibleNotificationClasses() as $value => $text)
                                <div>
                                    <input type="radio" id="notification_class_{{ $value }}" name="notification_class" value="{{ $value }}" @if(old('notification_class', $notification?->notification_class) === $value) checked @endif>
                                    <label for="notification_class_{{ $value }}">{{ $text }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="needs_confirmation">{{  __('Needs confirmation') }}</label>
                        <div>
                            <input
                                type="checkbox"
                                id="needs_confirmation"
                                name="needs_confirmation"
                                aria-describedby="needs_confirmation_error"
                                value="1"
                                @if(old('needs_confirmation', $notification?->needs_confirmation ? '1' : '') === '1') checked @endif
                            />
                            <x-input-error for="needs_confirmation" id="needs_confirmation_error" />
                        </div>
                    </div>

                    <div>
                        <label for="is_enabled">{{  __('Enabled') }}</label>
                        <div>
                            <input
                                type="checkbox"
                                id="is_enabled"
                                name="is_enabled"
                                aria-describedby="is_enabled_error"
                                value="1"
                                @if(old('is_enabled', $notification?->is_enabled ? '1' : '') === '1') checked @endif
                            />
                            <x-input-error for="is_enabled" id="is_enabled_error" />
                        </div>
                    </div>

                    <div>
                        <label for="start_date">{{  __('Visible from') }}</label>
                        <div>
                            <input
                                id="start_date"
                                name="start_date"
                                type="datetime-local"
                                value="{{ old('start_date', $notification?->start_date?->format('Y-m-d\TH:i')) }}"
                            />
                            <x-collapsed-explanation :label="__('Visible from')">
                                {{ __('The timezone of the date is Europe/Amsterdam.') }}
                            </x-collapsed-explanation>
                            <x-input-error for="start_date" id="start_date_error" />
                        </div>
                    </div>

                    <div>
                        <label for="end_date">{{  __('Visible till') }}</label>
                        <div>
                            <input
                                id="end_date"
                                name="end_date"
                                type="datetime-local"
                                value="{{ old('end_date', $notification?->end_date?->format('Y-m-d\TH:i')) }}"
                            />
                            <x-collapsed-explanation :label="__('Visible till')">
                                {{ __('The timezone of the date is Europe/Amsterdam.') }}
                            </x-collapsed-explanation>
                            <x-input-error for="end_date" id="end_date_error" />
                        </div>
                    </div>
                </fieldset>

                <x-button type="submit">{{ __('Submit') }}</x-button>
            </form>
        </div>
    </section>

    @empty($notification)
    <section>
        <div>
            <h1>{{ __('Enabled notifications') }}</h1>
            @if(count($enabledNotifications))
            <div class="horizontal-scroll">
                <table>
                    <caption>{{ __('Enabled notifications') }}:</caption>
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Visible from') }}</th>
                            <th>{{ __('Visible till') }}</th>
                            <th>{{ __('Deactivate') }}</th>
                            <th>{{ __('Edit') }}</th>
                            <th>{{ __('Delete') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enabledNotifications as $notification)
                        <tr>
                            <td>{{ $notification->title }}</td>
                            <td>{{ $notification->readable_category }}</td>
                            <td>{{ $notification->start_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                            <td>{{ $notification->end_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                            <td>
                                <form method="POST" action="{{ route('general-notifications.patch', $notification->id) }}">
                                    @method('PATCH')
                                    <input type="hidden" name="is_enabled" value="0">
                                    <x-button class="ro-icon ro-icon-on-off action-button">{{ __('Deactivate') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('general-notifications.edit', $notification->id) }}">
                                    {{ __('Edit') }}
                                </a>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('general-notifications.destroy', $notification->id) }}">
                                    @method('DELETE')
                                    <x-button class="ro-icon ro-icon-close action-button">{{ __('Delete') }}</x-button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                {{ __('No enabled notifications found') }}
            </p>
            @endif
        </div>
    </section>

    <section>
        <div>
            <h1>{{ __('Disabled notifications') }}</h1>
            @if(count($disabledNotifications))
            <div class="horizontal-scroll">
                <table>
                    <caption>{{ __('Disabled notifications') }}:</caption>
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Visible from') }}</th>
                            <th>{{ __('Visible till') }}</th>
                            <th>{{ __('Activate') }}</th>
                            <th>{{ __('Edit') }}</th>
                            <th>{{ __('Delete') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($disabledNotifications as $notification)
                        <tr>
                            <td>{{ $notification->title }}</td>
                            <td>{{ $notification->readable_category }}</td>
                            <td>{{ $notification->start_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                            <td>{{ $notification->end_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                            <td>
                                <form method="POST" action="{{ route('general-notifications.patch', $notification->id) }}">
                                    @method('PATCH')
                                    <input type="hidden" name="is_enabled" value="1">
                                    <x-button class="ro-icon ro-icon-on-off action-button">{{ __('Activate') }}</x-button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('general-notifications.edit', $notification->id) }}">
                                    {{ __('Edit') }}
                                </a>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('general-notifications.destroy', $notification->id) }}">
                                    @method('DELETE')
                                    <x-button class="ro-icon ro-icon-close action-button">{{ __('Delete') }}</x-button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                {{ __('No disabled notifications found') }}
            </p>
            @endif
        </div>
    </section>
    @endempty
</x-app-layout>
