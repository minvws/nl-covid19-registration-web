<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Services\Signup\DtoContactOtpService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ContactOtpCode extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(private DtoContactOtpService $contactOtpService, private string $contactId)
    {
        //
    }

    /**
     * Determine if the component should be rendered.
     *
     * @return bool
     */
    public function shouldRender(): bool
    {
        return !empty($this->contactOtpService->getOtpCode($this->contactId));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Factory
     */
    public function render(): View|Factory
    {
        return view('components.contact-otp-code', [
            'otpCode' => $this->contactOtpService->getOtpCode($this->contactId)
        ]);
    }
}
