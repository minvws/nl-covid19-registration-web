@extends('layouts.email')

<div class="page">
    <p>{{ __('Dear :name', ['name' => $user->name]) }},</p>

    <p>{{ __('You have requested a reset through BRBA.nl.') }}</p>

    <p>{{ __('Please click the link below to complete the process. The link is valid for :minutes minutes.', ['minutes' => $timeout]) }}</p>

    <p><a href="{{ $resetLink }}">{{ $resetLink }}</a></p>

    <p>{{ __('Keep your password safely and do not share your password with others.') }}</p>

    <p>{{ __('If you have any questions, please contact us through helpdesk@brba.nl.') }}</p>

    <p>{{ __('Kind regards') }},</p>

    <p>{{ __('The BRBA team') }}</p>
</div>
