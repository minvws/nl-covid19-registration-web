<div>
    <h2>{{ __('Organisation') }}</h2>
    <dl>
        <div>
            <dt>{{ __('Company') }}</dt>
            <dd>{{ $organisation->getCompany() }}</dd>
        </div>

        <div>
            <dt>{{ __('Category') }}</dt>
            <dd>{{ $organisation->getCategory() }}</dd>
        </div>

        <div>
            <dt>{{ __('Commerce Number') }}</dt>
            <dd>{{ $organisation->getCommerceNumber() }}</dd>
        </div>

        <div>
            <dt>{{ __('Registered chamber of commerce name') }}</dt>
            <dd>{{ $organisation->getKvkBusinessName() ?? "" }}</dd>
        </div>

        <div>
            <dt>{{ __('Zipcode') }}</dt>
            <dd>{{ $organisation->getZipcode() }}</dd>
        </div>

        <div>
            <dt>{{ __('House number') }}</dt>
            <dd>{{ $organisation->getHouseNumber() }}</dd>
        </div>

        @if (isset($organisation->getBagInfo()["omschrijving"]))
            <div>
                <dt>{{ __("Address") }}</dt>
                <dd>{{ $organisation->getBagInfo()["omschrijving"] }}</dd>
            </div>
        @endif
    </dl>
</div>

<div>
    <h2>{{ __('Authorised Signatory') }}</h2>
    <dl>
        <div>
            <dt>{{ __("Name") }}</dt>
            <dd>{{ $organisation->getSignatoryName() }}</dd>
        </div>

        <div>
            <dt>{{ __("Email") }}</dt>
            <dd>{{ $organisation->getSignatoryEmail() }}</dd>
        </div>

        <div>
            <dt>{{ __("Phone") }}</dt>
            <dd>{{ $organisation->getSignatoryPhone() }}</dd>
        </div>
    </dl>
</div>

<div>
    <h2>{{ __('Contacts') }}</h2>
    @foreach ($organisation->getContacts() ?? [] as $contact)
    <dl>
        <div>
            <dt>{{ __('Name') }}</dt>
            <dd>{{ $contact->getName() }}</dd>
        </div>

        <div>
            <dt>{{ __('Function') }}</dt>
            <dd>{{ $contact->getFunction() }}</dd>
        </div>

        <x-contact-otp-code :contact-id="$contact->getId()" />
    </dl>
    @endforeach
</div>
