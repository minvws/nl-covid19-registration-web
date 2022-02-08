<?php

declare(strict_types=1);

namespace App\Models;

use Auth;
use Eloquent;
use App\Exceptions\InspectionRequestCreationException;
use App\Models\Casts\SmimeCast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use App\Models\Traits\HasUuid;
use Exception;

/**
 * App\Models\InspectionRequest
 *
 * @author Pauline Vos <info@pauline-vos.nl>
 * @property string $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $requester
 * @property string $public_key
 * @property string $keyid_client
 * @property string $keyid_server
 * @property SmimeCast $registration
 * @property string|null $response
 * @property bool $read
 * @property \Illuminate\Support\Carbon|null $read_at
 * @property bool $resolved
 * @method static Builder|InspectionRequest newModelQuery()
 * @method static Builder|InspectionRequest newQuery()
 * @method static Builder|InspectionRequest query()
 * @method static Builder|InspectionRequest whereCreatedAt($value)
 * @method static Builder|InspectionRequest whereId($value)
 * @method static Builder|InspectionRequest whereKeyidClient($value)
 * @method static Builder|InspectionRequest whereKeyidServer($value)
 * @method static Builder|InspectionRequest wherePublicKey($value)
 * @method static Builder|InspectionRequest whereRead($value)
 * @method static Builder|InspectionRequest whereReadAt($value)
 * @method static Builder|InspectionRequest whereRegistration($value)
 * @method static Builder|InspectionRequest whereRequester($value)
 * @method static Builder|InspectionRequest whereResolved($value)
 * @method static Builder|InspectionRequest whereResponse($value)
 * @method static Builder|InspectionRequest whereUpdatedAt($value)
 * @mixin Eloquent
 */
final class InspectionRequest extends Model
{
    use HasFactory;
    use HasUuid;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    protected $primaryKey = 'id';

    protected $fillable = [
        'public_key',
        'registration',
        'resolved'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'synchronised_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'read_at' => 'datetime',
        'resolved' => 'boolean',
        'registration' => SmimeCast::class,
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function (InspectionRequest $request) {
                $user = Auth::user();
                if (!$user instanceof User) {
                    throw InspectionRequestCreationException::notLoggedIn();
                }

                $request->requester = $user->email;
            }
        );
    }

    /**
     * @param string $key
     * @return string
     * @throws \SodiumException
     * @throws Exception
     */
    public function getLocalizedEncryptedResponse(string $key): string
    {
        // Decrypt using the inspections key
        $response = $this->response;
        if (empty($response)) {
            throw new Exception("Received empty response.");
        }

        $keypair = sodium_crypto_box_keypair_from_secretkey_and_publickey(
            config('crypto.inspections_key'),
            config('crypto.inspections_public_key')
        );
        $decryptedResponse = sodium_crypto_box_seal_open(
            sodium_hex2bin($response),
            $keypair
        );

        if (!$decryptedResponse) {
            throw new Exception("Decryption failed.");
        }

        // Encrypt again using provided frontend key
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $decryptedResponse,
                sodium_hex2bin($key)
            )
        );
        sodium_memzero($decryptedResponse);
        return $encrypted;
    }
}
