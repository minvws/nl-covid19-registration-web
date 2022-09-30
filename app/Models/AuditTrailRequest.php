<?php

declare(strict_types=1);

namespace App\Models;

use Auth;
use Eloquent;
use Exception;
use App\Models\Traits\HasUuid;
use App\Models\Casts\SmimeCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\AuditTrailRequest
 *
 * @property string $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $requester
 * @property string $public_key
 * @property SmimeCast $registration
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string|null $response
 * @property bool $resolved
 * @property int $request_offset
 * @property string|null $parent_id
 * @property string|null $aggregate_id
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string $request_type
 * @property bool $is_aggregate
 * @property-read AuditTrailRequest|null $aggregate
 * @property-read \Illuminate\Database\Eloquent\Collection|AuditTrailRequest[] $children
 * @property-read int|null $children_count
 * @property-read AuditTrailRequest|null $parent
 * @method static Builder|AuditTrailRequest newModelQuery()
 * @method static Builder|AuditTrailRequest newQuery()
 * @method static Builder|AuditTrailRequest query()
 * @method static Builder|AuditTrailRequest whereAggregateId($value)
 * @method static Builder|AuditTrailRequest whereCreatedAt($value)
 * @method static Builder|AuditTrailRequest whereEndDate($value)
 * @method static Builder|AuditTrailRequest whereId($value)
 * @method static Builder|AuditTrailRequest whereIsAggregate($value)
 * @method static Builder|AuditTrailRequest whereKeyidClient($value)
 * @method static Builder|AuditTrailRequest whereKeyidServer($value)
 * @method static Builder|AuditTrailRequest whereParentId($value)
 * @method static Builder|AuditTrailRequest wherePublicKey($value)
 * @method static Builder|AuditTrailRequest whereRegistration($value)
 * @method static Builder|AuditTrailRequest whereRequestOffset($value)
 * @method static Builder|AuditTrailRequest whereRequestType($value)
 * @method static Builder|AuditTrailRequest whereRequester($value)
 * @method static Builder|AuditTrailRequest whereResolved($value)
 * @method static Builder|AuditTrailRequest whereResponse($value)
 * @method static Builder|AuditTrailRequest whereStartDate($value)
 * @method static Builder|AuditTrailRequest whereUpdatedAt($value)
 * @mixin Eloquent
 */
final class AuditTrailRequest extends Model
{
    use HasFactory;
    use HasUuid;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    protected $primaryKey = 'id';

    protected $fillable = [
        'registration',
        'public_key',
        'resolved',
        'parent_id',
        'aggregate_id',
        'is_aggregate',
        'page',
        'start_date',
        'end_date',
        'request_type',
        'request_offset'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'registration' => SmimeCast::class,
        'is_aggregate' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function (AuditTrailRequest $request) {
                $user = Auth::user();
                if (!$user instanceof User) {
                    throw new Exception("Only logged in users are allowed to create audit trail requests");
                }

                $request->requester = $user->email;
            }
        );
    }

    /**
     * @return int
     */
    public function getDecryptedOffset()
    {
        // Decrypt using the audit trail request key
        // This key is used to decrypt the incoming data from harrie-5
        $response = $this->response;
        if (!$response) {
            return 0;
        }
        $keypair = sodium_crypto_box_keypair_from_secretkey_and_publickey(
            config('crypto.audits_key'),
            config('crypto.audits_public_key')
        );
        $decryptedResponse = sodium_crypto_box_seal_open(
            sodium_hex2bin($response),
            $keypair
        );
        if (!$decryptedResponse) {
            throw new Exception("Decryption failed");
        }

        $decodedResponse = json_decode($decryptedResponse);
        if ($decodedResponse->count > 0) {
            /** @var array $v */
            $v = $decodedResponse->result;
            return collect($v)->last()->id;
        }
        return 0;
    }

    /**
     * Get all the event codes that are used in this aggegrate response
     * @param string $key
     *
     * @return string|null
     */
    public function getEventCodeInfo($key)
    {
        $aggregate = $this->response;
        if (!$aggregate) {
            return null;
        }

        $keypair = sodium_crypto_box_keypair_from_secretkey_and_publickey(
            config('crypto.audits_key'),
            config('crypto.audits_public_key')
        );
        $decryptedResponse = sodium_crypto_box_seal_open(
            sodium_hex2bin($aggregate),
            $keypair
        );

        if (!$decryptedResponse) {
            throw new Exception("Decryption failed.");
        }

        $eventCodes = [];
        // Loop through every aggregate object
        foreach (json_decode($decryptedResponse)->aggregate as $email => $eventObject) {
            // Loop through results for this registrant
            foreach ($eventObject as $eventCode => $actionObject) {
                // Prevent duplicates
                if (in_array($eventCode, $eventCodes)) {
                    continue;
                }
                $eventCodes[] = $eventCode;
            }
        }

        // Get all available event codes from config
        $eventCodesMapping = config("audit_trails.event_codes");
        $eventCodeLegend = [];
        foreach ($eventCodes as $eventCode) {
            // Skip unknown event code
            if (!array_key_exists($eventCode, $eventCodesMapping)) {
                continue;
            }
            $eventCodeLegend[$eventCode] = $eventCodesMapping[$eventCode];
        }

        // Encrypt again using provided frontend key
        $value = json_encode($eventCodeLegend);
        if (!$value) {
            throw new Exception("Failed to encode event codes");
        }
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $value,
                sodium_hex2bin($key)
            )
        );
        sodium_memzero($value);

        return $encrypted;
    }

    /**
     * @param string $key
     * @return string
     */
    public function getLocalizedEncryptedResponse(string $key): string
    {
        // Decrypt using the audit trail request key
        // This key is used to decrypt the incoming data from harrie-5
        $response = $this->response;
        if (!$response) {
            throw new Exception("Decryption failed because response is empty");
        }
        $keypair = sodium_crypto_box_keypair_from_secretkey_and_publickey(
            config('crypto.audits_key'),
            config('crypto.audits_public_key')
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

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(AuditTrailRequest::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(AuditTrailRequest::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function aggregate(): BelongsTo
    {
        return $this->belongsTo(AuditTrailRequest::class, 'aggregate_id');
    }
}
