<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\UziWhitelist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use MinVWS\PUZI\Exceptions\UziAllowedRoleException;
use MinVWS\PUZI\Exceptions\UziException;
use MinVWS\PUZI\UziReader;
use MinVWS\PUZI\UziValidator;

/**
 * Class UziService
 *
 * @package App\Services
 * @author annejan@noprotocol.nl
 * @author jthijssen@noxlogic.nl
 */
class UziPasService
{
    protected UziReader $reader;
    protected UziValidator $validator;
    protected array $adminRoles;

    /**
     * UziService constructor.
     */
    public function __construct(UziReader $reader, UziValidator $validator, array $adminRoles = [])
    {
        $this->reader = $reader;
        $this->validator = $validator;
        $this->adminRoles = $adminRoles;
    }

    /**
     * @throws UziException
     */
    public function getUserFromUzi(Request $request): User
    {
        $creator = null;
        try {
            $this->validator->validate($request);
        } catch (UziAllowedRoleException $e) {
            $uziInfo = $this->reader->getDataFromRequest($request);
            if (is_null($uziInfo)) {
                throw new UziException('Cannot read UZI info');
            }

            // Role or type are not correct. Check whitelist to see if we are allowed anyway
            if (UziWhitelist::whereUziNumber($uziInfo->getUziNumber())->whereActive(true)->exists()) {
                /** @var UziWhitelist $whitelist */
                $whitelist = UziWhitelist::whereUziNumber($uziInfo->getUziNumber())->whereActive(true)->firstOrFail();
                $creator = $whitelist->created_by;
            } elseif (UziWhitelist::whereUziNumber($uziInfo->getSubscriberNumber())->whereActive(true)->exists()) {
                /** @var UziWhitelist $whitelist */
                $whitelist = UziWhitelist::whereUziNumber(
                    $uziInfo->getSubscriberNumber()
                )->whereActive(true)->firstOrFail();
                $creator = $whitelist->created_by;
            } else {
                throw new UziException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
            }
        }

        $uziInfo = $this->reader->getDataFromRequest($request);
        if (is_null($uziInfo)) {
            throw new UziException('Cannot read UZI info');
        }

        $name = ($uziInfo->getGivenName() ?: '') . ' ' . ($uziInfo->getSurName() ?: '');
        $email = $uziInfo->getUziNumber() . '@uzi.pas';

        $user = User::whereEmail($email)->first();
        if ($user === null) {
            $user = User::create([
                'email' => $email,
                'name' => $name,
                'password' => Hash::make(uniqid()),
                'onboarded' => true,
                'is_admin' => in_array(substr($uziInfo->getRole(), 0, 3), $this->adminRoles),
                'is_auditor' => false,
                'created_by' => $creator,
            ]);
            $user->password_updated_at = now();
            $user->save();
        }

        // Always check if the uzi role is an admin role. It will probably never change (otherwise uzi number will
        // change too and this becomes a complete new user), but just in case of exceptions, we do an extra check
        $user->is_admin = in_array(substr($uziInfo->getRole(), 0, 3), $this->adminRoles);
        $user->save();

        return $user;
    }
}
