<?php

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
use MinVWS\PUZI\UziValidator;

/**
 * Class UziService
 *
 * @package App\Services
 * @author annejan@noprotocol.nl
 * @author jthijssen@noxlogic.nl
 */
class UziService
{
    /**
     * @var UziReader
     */
    protected $reader;
    /**
     * @var UziValidator
     */
    protected $validator;

    // These roles are considered admin users
    protected const ADMIN_UZI_ROLES = [
        UziConstants::UZI_ROLE_DOCTOR,
        UziConstants::UZI_ROLE_PHARMACIST,
    ];

    /**
     * UziService constructor.
     *
     * @param UziReader $reader
     * @param UziValidator $validator
     */
    public function __construct(UziReader $reader, UziValidator $validator)
    {
        $this->reader = $reader;
        $this->validator = $validator;
    }

    /**
     * @param Request $request
     * @return User
     * @throws UziException
     */
    public function getUserFromUzi(Request $request): User
    {
        $uziUser = $this->reader->getDataFromRequest($request);

        $creator = null;
        try {
            $this->validator->validate($uziUser);
        } catch (UziAllowedRoleException $e) {
            // Role or type are not correct. Check whitelist to see if we are allowed anyways
            if (UziWhitelist::whereUziNumber($uziUser->getUziNumber())->whereActive(true)->exists()) {
                /** @var UziWhitelist $whitelist */
                $whitelist = UziWhitelist::whereUziNumber($uziUser->getUziNumber())->whereActive(true)->firstOrFail();
                $creator = $whitelist->created_by;
            } elseif (UziWhitelist::whereUziNumber($uziUser->getSubscriberNumber())->whereActive(true)->exists()) {
                /** @var UziWhitelist $whitelist */
                $whitelist = UziWhitelist::whereUziNumber(
                    $uziUser->getSubscriberNumber()
                )->whereActive(true)->firstOrFail();
                $creator = $whitelist->created_by;
            } else {
                throw new UziException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
            }
        }

        $name = ($uziUser->getGivenName() ?: '') . ' ' . ($uziUser->getSurName() ?: '');
        $email = $uziUser->getUziNumber() . '@uzi.pas';

        $user = User::whereEmail($email)->first();
        if ($user === null) {
            $user = User::create([
                'email' => $email,
                'name' => $name,
                'password' => Hash::make(uniqid()),
                'onboarded' => true,
                'is_admin' => in_array(substr($uziUser->getRole(), 0, 3), self::ADMIN_UZI_ROLES),
                'is_auditor' => false,
                'created_by' => $creator,
            ]);
            $user->password_updated_at = now();
            $user->save();
        }

        return $user;
    }
}
