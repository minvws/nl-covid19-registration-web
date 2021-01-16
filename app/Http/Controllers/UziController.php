<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use phpseclib3\File\X509;

/**
 * Class UziController.
 *
 * @package App\Http\Controllers
 * @author annejan@noprotocol.nl
 */
class UziController extends Controller
{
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
        /** @var string $pem */
        $pem = $request->server('SSL_CLIENT_CERT');
        if (!$pem) {
            abort(403, __('No client certificate presented, this should never happen!'));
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
        }
        $name = $givenName. ' ' . $surName;
        foreach($cert['tbsCertificate']['extensions'] as $extension) {
            if ($extension['extnId'] === "id-ce-subjectAltName") {
                foreach ($extension['extnValue'] as $value) {
                    if ($value['otherName']['type-id'] === "2.5.5.5") {
                        if (!isset($value['otherName']['value']['ia5String'])) {
                            abort(403, __('No 2.5.5.5 ia5String'));
                        }
                        $subjectAltName = $value['otherName']['value']['ia5String'];
                        $data = explode('-', $subjectAltName);
                        if (App::environment('production') &&
                            $data[0] !== '2.16.528.1.1003.1.3.5.5.2' &&
                            $data[0] !== '2.16.528.1.1003.1.3.5.5.3') {
                            abort(403, __('CA OID not UZI register Care Provider or named employee'));
                        }
                        if ($data[1] !== '1') {
                            abort(403, __('version not 1'));
                        }
                        if (!in_array($data[3], ['Z', 'N'])) {
                            abort(403, __('card type not Care Provider or named employee'));
                        }
                        if (strpos($data[5], '01.') !== 0 &&
                            strpos($data[5], '17.') !== 0) {
                            abort(403, __('role not Doctor or Pharmacist'));
                        }
                        // $abonneenummer = $data[4];
                        // $agb-code = $data[6];
                        $email = $data[2].'@uzi.pas';
                        $user = User::whereEmail($email)->first();
                        if ($user === null) {
                            $user = User::create([
                                'email' => $email,
                                'name' => $name,
                                'password' => 42, // not a valid bcrypt hash
                                'onboarded' => true,
                                'is_admin' => $data[3] === 'Z',
                            ]);
                            $user->password_updated_at = now();
                            $user->save();
                        }
                    }
                }
            }
        }
        if ($user === null) {
            abort(403, 'No valid data found.');
        }
        return $user;
    }
}
