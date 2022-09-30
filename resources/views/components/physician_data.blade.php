<div>
    <h2>{{ __('Personal Data') }}</h2>
    <dl>
        <div>
            <dt>{{ __('Name') }}</dt>
            <dd>{{ $physician->getName() }}</dd>
        </div>

        <div>
            <dt>{{ __('Email') }}</dt>
            <dd>{{ $physician->getEmail() }}</dd>
        </div>

        <div>
            <dt>{{ __('Phone') }}</dt>
            <dd>{{ $physician->getPhone() }}</dd>
        </div>
    </dl>
</div>


@if ($physician->isSignupWithOtp() == false)
    <div>
        <h2>{{ __('Practice')}}</h2>

        <dl>
            <div>
                <dt>{{ __('Practice name') }}</dt>
                <dd>{{ $physician->getFirstOrganisation()->getPracticeName() }}</dd>
            </div>

            <div>
                <dt>{{ __('Commerce Number') }}</dt>
                <dd>{{ $physician->getFirstOrganisation()->getCommerceNumber() }}</dd>
            </div>

            <div>
                <dt>{{ __('Registered chamber of commerce name') }}</dt>
                <dd>{{ $physician->getFirstOrganisation()->getKvkBusinessName() }}</dd>
            </div>

            <div>
                <dt>{{ __('Address') }}</dt>
                <dd>{{ $physician->getFirstOrganisation()->getBagDescription() }}</dd>
            </div>

            <div>
                <dt>{{ __('Phone') }}</dt>
                <dd>{{ $physician->getFirstOrganisation()->getPracticePhone() }}</dd>
            </div>
        </dl>
    </div>

@else
    <div>
        <h2>{{ __('Organisation(s)')}}</h2>
        @foreach ($physician->getOrganisations() as $organisation)
            <dl>
                <div>
                    <dt>{{ __('Name') }}</dt>
                    <dd>{{ $organisation->getCompany() }}</dd>
                </div>

                <div>
                    <dt>{{ __('Name as registered in chamber of commerce') }}</dt>
                    <dd>{{ $organisation->getKvkBusinessName() }}</dd>
                </div>

                <div>
                    <dt>{{ __('Address') }}</dt>
                    <dd>{{ $organisation->getBagDescription() }}</dd>
                </div>
            </dl>
        @endforeach
    </div>
@endif

@if ($physician->getDeliveryName() !== "")
    <div>
        <h2>{{ __('Delivery location')}}</h2>

        <dl>
            <div class="ro-form-field mt-4">
                <dt>{{ __('Delivery location') }}</dt>
                <dd>{{ $physician->getDeliveryName() }}</dd>
            </div>

            <div class="ro-form-field mt-4">
                <dt>{{ __('Address') }}</dt>
                <dd>{{ $physician->getDeliveryBagInfo()['omschrijving'] ?? '' }}</dd>
            </div>
        </dl>
    </div>

@endif

