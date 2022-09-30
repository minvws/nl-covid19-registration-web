<?php

declare(strict_types=1);

namespace App\Services\Signup;

use App\Dto\Contact;
use Illuminate\Support\Facades\Session;

class DtoContactOtpService
{
    public function getOtpCode(string $contactId): string
    {
        return Session::get('otp_codes.' . $contactId, '');
    }

    public function storeOtpCode(Contact $contact, string $otpCode): void
    {
        Session::put('otp_codes.' . $contact->getId(), $otpCode);
    }
}
