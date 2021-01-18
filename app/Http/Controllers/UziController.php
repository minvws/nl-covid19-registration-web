<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use phpseclib3\File\X509;

/**
 * Class UziController.
 *
 * For reference please read
 * https://www.zorgcsp.nl/documents/RK1%20CPS%20UZI-register%20V10.2%20ENG.pdf
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UziController extends Controller
{
    const OID_CA_CARE_PROFESSIONAL = '2.16.528.1.1003.1.3.5.5.2'; // Reference page 59
    const OID_CA_NAMED_EMPLOYEE = '2.16.528.1.1003.1.3.5.5.3';    // Reference page 59
    const OID_IA5STRING = '2.5.5.5';      // https://oidref.com/2.5.5.5
    const UZI_ROLE_DOCTOR = '01.';        // Reference page 89
    const UZI_ROLE_PHARMACIST = '17.';    // Reference page 89
    const UZI_ROLE_NURSE = '30.';         // Reference page 89
    const UZI_ROLE_PHYS_ASSISTANT = '81.';// Reference page 89
    const UZI_TYPE_CARE_PROVIDER = 'Z';   // Reference page 60
    const UZI_TYPE_NAMED_EMPLOYEE = 'N';  // Reference page 60
    const ALLOWED_UZI_TYPES = [
        self::UZI_TYPE_CARE_PROVIDER,
        self::UZI_TYPE_NAMED_EMPLOYEE
    ];

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view('uzi.login');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function login(Request $request)
    {
        $user = self::getUserFromUzi($request);
        auth()->login($user);
        return redirect()->route(config('routes.vaccinations').'.create')
            ->with('success', __('Logged in successfully.'));
    }

    /**
     * @param Request $request
     * @return User
     */
    public static function getUserFromUzi(Request $request): User
    {
        if ($request->server('SSL_CLIENT_VERIFY') !== 'SUCCESS') {
            abort(412, __('Apache client cert check not passed'));
        }
        /** @var string $pem */
        $pem = $request->server('SSL_CLIENT_CERT');
        if (!$pem) {
            abort(403, __('No client certificate presented'));
        }
        $x509 = new X509();
        $cert = $x509->loadX509($pem);
        $user = null;
        $surName = null;
        $givenName = null;

        if(!isset($cert['tbsCertificate']['subject']['rdnSequence'])) {
            abort(403, __('No subject rdnSequence'));
        }
        foreach($cert['tbsCertificate']['subject']['rdnSequence'] as $sequence) {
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
        $name = ($givenName ?: ''). ' ' . ($surName ?: '');
        foreach($cert['tbsCertificate']['extensions'] as $extension) {
            if ($extension['extnId'] === "id-ce-subjectAltName") {
                foreach ($extension['extnValue'] as $value) {
                    if ($value['otherName']['type-id'] === self::OID_IA5STRING) {
                        if (!isset($value['otherName']['value']['ia5String'])) {
                            abort(403, __('No ia5String'));
                        }
                        $subjectAltName = $value['otherName']['value']['ia5String'];
                        /**
                         * @var array $data
                         * Reference page 60
                         */
                        $data = explode('-', $subjectAltName);
                        if (App::environment('production') &&
                            $data[0] !== self::OID_CA_CARE_PROFESSIONAL &&
                            $data[0] !== self::OID_CA_NAMED_EMPLOYEE) {
                            abort(403, __('CA OID not UZI register Care Provider or named employee'));
                        }
                        if ($data[1] !== '1') {
                            abort(403, __('UZI version not 1'));
                        }
                        if (!in_array($data[3], self::ALLOWED_UZI_TYPES)) {
                            abort(403, __('UZI card type not Care Provider or named employee'));
                        }
                        if (strpos($data[5], self::UZI_ROLE_DOCTOR) !== 0 &&
                            strpos($data[5], self::UZI_ROLE_PHARMACIST) !== 0 &&
                            strpos($data[5], self::UZI_ROLE_PHYS_ASSISTANT) !== 0 &&
                            strpos($data[5], self::UZI_ROLE_NURSE) !== 0) {
                            abort(403, __('UZI role not Doctor, Assistant, Nurse or Pharmacist'));
                        }
                        $email = $data[2].'@uzi.pas';
                        $user = User::whereEmail($email)->first();
                        if ($user === null) {
                            $user = User::create([
                                'email' => $email,
                                'name' => $name,
                                'password' => Hash::make(uniqid()),
                                'onboarded' => true,
                                'is_admin' => (strpos($data[5], self::UZI_ROLE_DOCTOR) === 0 ||
                                    strpos($data[5], self::UZI_ROLE_PHARMACIST) === 0),
                            ]);
                            $user->password_updated_at = now();
                            $user->save();
                        }
                    }
                }
            }
        }
        if ($user === null) {
            abort(403, 'No valid UZI data found');
        }
        return $user;
    }
}
