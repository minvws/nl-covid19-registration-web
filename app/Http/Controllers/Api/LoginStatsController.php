<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Models\LoginActivity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoginStatsController
{
    public function __invoke(Request $request): JsonResponse
    {
        $loginActivity = LoginActivity::getCountPerLoggedInFrom()
            ->whereBetweenDatesOrLast7Days(
                $this->getCarbonFromDateString($request->get('from')),
                $this->getCarbonFromDateString($request->get('to')),
            )
            ->toBase()
            ->get()
            ->mapWithKeys(fn($row) => [$row->logged_in_from => $row->count]);

        $result = collect(LoginActivity::LOGGED_IN_FROM_LOCATIONS)
            ->mapWithKeys(fn($location) => [$location => 0])
            ->merge($loginActivity);

        return response()->json($result);
    }

    public function uziPilotStats(Request $request): JsonResponse
    {
        $result = LoginActivity::getCountPerUserId()
            ->whereBetweenDatesOrLast7Days(
                $this->getCarbonFromDateString($request->get('from')),
                $this->getCarbonFromDateString($request->get('to')),
            )
            ->where('logged_in_from', '=', LoginActivity::FROM_UZIPILOT_DIGID)
            ->toBase()
            ->get()
            ->mapWithKeys(fn($row) => [$this->getUziNumber($row->user_id) => $row->count])
            ->toArray();

        return response()->json($result);
    }

    public function getCarbonFromDateString(?string $data): ?Carbon
    {
        if ($data === null) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $data) ?: null;
    }

    public function getUziNumber(int $userId): string
    {
        /** @var User|null $user */
        $user = User::find($userId);
        if ($user === null) {
            return '';
        }

        return $user->uzi_number ?? '';
    }
}
