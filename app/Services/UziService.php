<?php

namespace App\Services;

use App\Exceptions\UziException;
use App\Models\User;
use App\Models\UziWhitelist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use phpseclib3\File\X509;

/**
 * Class UziService
 *
 * For reference please read
 * https://www.zorgcsp.nl/documents/RK1%20CPS%20UZI-register%20V10.2%20ENG.pdf
 *
 * @package App\Services
 * @author annejan@noprotocol.nl
 */
class UziService
{
    protected const OID_CA_CARE_PROFESSIONAL = '2.16.528.1.1003.1.3.5.5.2'; // Reference page 59
    protected const OID_CA_NAMED_EMPLOYEE = '2.16.528.1.1003.1.3.5.5.3';    // Reference page 59
    protected const OID_IA5STRING = '2.5.5.5';                              // https://oidref.com/2.5.5.5
    protected const UZI_ROLE_DOCTOR = '01.';                                // Reference page 89
    protected const UZI_ROLE_PHARMACIST = '17.';                            // Reference page 89
    protected const UZI_ROLE_NURSE = '30.';                                 // Reference page 89
    protected const UZI_ROLE_PHYS_ASSISTANT = '81.';                        // Reference page 89
    protected const UZI_TYPE_CARE_PROVIDER = 'Z';                           // Reference page 60
    protected const UZI_TYPE_NAMED_EMPLOYEE = 'N';                          // Reference page 60

    protected const ALLOWED_UZI_TYPES = [
        self::UZI_TYPE_CARE_PROVIDER,
        self::UZI_TYPE_NAMED_EMPLOYEE
    ];

    protected const ALLOWED_UZI_ROLES = [
        self::UZI_ROLE_DOCTOR,
        self::UZI_ROLE_PHARMACIST,
        self::UZI_ROLE_NURSE,
        self::UZI_ROLE_PHYS_ASSISTANT,
    ];

    protected const ADMIN_UZI_ROLES = [
        self::UZI_ROLE_DOCTOR,
        self::UZI_ROLE_PHARMACIST,
    ];

    /** @var bool */
    protected $strictCAcheck = true;

    /**
     * UziService constructor.
     *
     * @param bool $strictCAcheck
     */
    public function __construct(bool $strictCAcheck)
    {
        $this->strictCAcheck = $strictCAcheck;
    }

    /**
     * @param Request $request
     * @return User
     * @throws UziException
     */
    public function getUserFromUzi(Request $request): User
    {
        if ($request->server('SSL_CLIENT_VERIFY') !== 'SUCCESS') {
            throw new UziException('Apache client cert check not passed');
        }

        /** @var string $pem */
        $pem = $request->server('SSL_CLIENT_CERT');
        if (!$pem) {
            throw new UziException('No client certificate presented');
        }
        $x509 = new X509();
        $cert = $x509->loadX509($pem);
        $user = null;
        $surName = null;
        $givenName = null;

        if (!isset($cert['tbsCertificate']['subject']['rdnSequence'])) {
            throw new UziException('No subject rdnSequence');
        }
        foreach ($cert['tbsCertificate']['subject']['rdnSequence'] as $sequence) {
            $data = reset($sequence);
            if ($data['type'] === 'id-at-surname') {
                $surName = $data['value']['utf8String'];
            }
            if ($data['type'] === 'id-at-givenName') {
                $givenName = $data['value']['utf8String'];
            }
            if ($givenName && $surName) {
                continue;
            }
        }
        $name = ($givenName ?: '') . ' ' . ($surName ?: '');
        foreach ($cert['tbsCertificate']['extensions'] as $extension) {
            if ($extension['extnId'] !== "id-ce-subjectAltName") {
                continue;
            }

            foreach ($extension['extnValue'] as $value) {
                if (!isset($value['otherName']) || $value['otherName']['type-id'] !== self::OID_IA5STRING) {
                    continue;
                }

                if (!isset($value['otherName']['value']['ia5String'])) {
                    throw new UziException('No ia5String');
                }
                $subjectAltName = $value['otherName']['value']['ia5String'];
                /**
                 * @var array $data
                 * Reference page 60
                 *
                 * [0] OID CA
                 * [1] UZI Version
                 * [2] UZI number
                 * [3] Card type
                 * [4] Subscriber number
                 * [5] Role (reference page 89)
                 * [6] AGB code
                 */
                $data = explode('-', $subjectAltName);
                if (!is_array($data) || count($data) < 6) {
                    throw new UziException('Incorrect SAN found');
                }

                if (
                    $this->strictCAcheck == true &&
                    $data[0] !== self::OID_CA_CARE_PROFESSIONAL &&
                    $data[0] !== self::OID_CA_NAMED_EMPLOYEE
                ) {
                    throw new UziException('CA OID not UZI register Care Provider or named employee');
                }
                if ($data[1] !== '1') {
                    throw new UziException('UZI version not 1');
                }
                if (!in_array($data[3], self::ALLOWED_UZI_TYPES)) {
                    throw new UziException('UZI card type not Care Provider or named employee');
                }
                $creator = null;
                if (!in_array(substr($data[5], 0, 3), self::ALLOWED_UZI_ROLES)) {
                    if (UziWhitelist::whereUziNumber($data[2])->whereActive(true)->exists()) {
                        /** @var UziWhitelist $whitelist */
                        $whitelist = UziWhitelist::whereUziNumber($data[2])->whereActive(true)->firstOrFail();
                        $creator = $whitelist->created_by;
                    } elseif (UziWhitelist::whereUziNumber($data[4])->whereActive(true)->exists()) {
                        /** @var UziWhitelist $whitelist */
                        $whitelist = UziWhitelist::whereUziNumber($data[4])->whereActive(true)->firstOrFail();
                        $creator = $whitelist->created_by;
                    } else {
                        throw new UziException('UZI role not Doctor, Assistant, Nurse or Pharmacist');
                    }
                }
                $email = $data[2] . '@uzi.pas';
                $user = User::whereEmail($email)->first();
                if ($user === null) {
                    $user = User::create([
                        'email' => $email,
                        'name' => $name,
                        'password' => Hash::make(uniqid()),
                        'onboarded' => true,
                        'is_admin' => in_array(substr($data[5], 0, 3), self::ADMIN_UZI_ROLES),
                        'created_by' => $creator,
                    ]);
                    $user->password_updated_at = now();
                    $user->save();
                }
            }
        }
        if ($user === null) {
            throw new UziException('No valid UZI data found');
        }
        return $user;
    }
}
