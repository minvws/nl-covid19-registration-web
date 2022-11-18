<?php

declare(strict_types=1);

namespace App\Services\BsnLookup;

use App\Http\Requests\LookupBsnRequest;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Api implements BsnLookupInterface
{
    protected string $host;
    protected string $token;
    protected string $cert;
    protected string $key;
    protected string $ca;

    public function __construct(string $host, string $token, string $cert, string $key, string $ca)
    {
        $this->host = $host;
        $this->token = $token;
        $this->cert = $cert;
        $this->key = $key;
        $this->ca = $ca;
    }

    public function lookup(LookupBsnRequest $request): array|false
    {
        /** @var User $user */
        $user = Auth::user();
        $adminEmail = $user->email;
        $adminName = $user->name;

        /** @var User|null $admin */
        $admin = $user->createdBy;
        if (!is_null($admin)) {
            $adminEmail = $admin->email;
            $adminName = $admin->name;
        }

        $response = Http::withOptions([
            'cert' => $this->cert,
            'ssl_key' => $this->key,
            'verify' => $this->ca,
        ])->post($this->host . "/lookup", [
            'bsn' => $request->bsn,
            'date_of_birth' => $request->date_of_birth,
            'access_token' => $this->token,
            'public_key' => $request->pubkey,
            'user_email' => $user->email,
            "user_name" => $user->name,
            "user_role" => $user->is_admin ? "admin" : "registrant",
            "organisation" => $user->organisation ? $user->organisation->agb_code : 'Onbekend',
            "admin_email" => $adminEmail,
            "admin_name" => $adminName
        ]);

        if ($response->status() == 500) {
            throw new Exception("Server failure on BSN endpoint");
        }

        if ($response->status() == 400) {
            $result = $response->json();
            if (isset($result['errors']) && $result['errors']) {
                throw new BadRequestHttpException($result['errors'][0]);
            } else {
                throw new BadRequestHttpException("Unknown error");
            }
        }

        if ($response->status() == 404) {
            throw new NotFoundHttpException("BSN was not found");
        }

        $result = $response->json();
        if (isset($result['errors']) && $result['errors']) {
            return false;
        }

        return $result['data'];
    }
}
