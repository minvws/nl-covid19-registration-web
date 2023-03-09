<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\UziWhitelist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use MinVWS\PUZI\Exceptions\UziAllowedRoleException;
use MinVWS\PUZI\Exceptions\UziAllowedTypeException;
use MinVWS\PUZI\Exceptions\UziException;
use MinVWS\PUZI\UziConstants;
use MinVWS\PUZI\UziReader;
use MinVWS\PUZI\UziUser;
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
        $uziInfo = $this->reader->getDataFromRequest($request);
        if (is_null($uziInfo)) {
            throw new UziException('Cannot read UZI pas');
        }

        $creator = null;
        try {
            $this->validator->validate($request);
        } catch (UziAllowedTypeException) {
            if ($uziInfo->getCardType() !== UziConstants::UZI_TYPE_NAMED_EMPLOYEE) {
                throw new UziException('UZI card type not Care Provider or named employee');
            }

            // Check whitelist to see if we are allowed anyway
            $creator = $this->checkWhitelistAndReturnCreator($uziInfo);
        } catch (UziAllowedRoleException) {
            // Role or type are not correct. Check whitelist to see if we are allowed anyway
            $creator = $this->checkWhitelistAndReturnCreator($uziInfo);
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

    /**
     * Check if the UZI is in the whitelist and return the creator if so
     *
     * @param UziUser $uziUser
     * @return int
     * @throws UziException
     */
    private function checkWhitelistAndReturnCreator(UziUser $uziUser): int
    {
        $uziNumber = $uziUser->getUziNumber();
        if (UziWhitelist::whereUziNumber($uziNumber)->whereActive(true)->exists()) {
            $whitelist = UziWhitelist::whereUziNumber($uziNumber)->whereActive(true)->firstOrFail();
            return $whitelist->created_by;
        }

        $subscriberNumber = $uziUser->getSubscriberNumber();
        if (UziWhitelist::whereUziNumber($subscriberNumber)->whereActive(true)->exists()) {
            $whitelist = UziWhitelist::whereUziNumber($subscriberNumber)->whereActive(true)->firstOrFail();
            return $whitelist->created_by;
        }

        throw new UziException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
    }
}
