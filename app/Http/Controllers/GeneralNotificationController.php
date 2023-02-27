<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\MarkNotificationsResolved;
use App\Models\User;
use App\Services\GeneralNotificationService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class GeneralNotificationController
{
    protected GeneralNotificationService $generalNotificationService;

    public function __construct(GeneralNotificationService $generalNotificationService)
    {
        $this->generalNotificationService = $generalNotificationService;
    }

    public function markRead(MarkNotificationsResolved $request): Response
    {
        /** @var User $user */
        $user = Auth::user();

        $this->generalNotificationService->markReadFromRequest($user, $request);

        return response()->noContent();
    }
}
