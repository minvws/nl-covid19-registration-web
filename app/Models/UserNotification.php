<?php

namespace App\Models;

use App\Models\Traits\Encrypted;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use SodiumException;

/**
 * App\Models\UserNotification
 *
 * @author annejan@noprotocol.nl
 * @property int $id
 * @property int $user_id
 * @property string $message
 * @property Carbon $registered_at
 * @property string|null $source
 * @property string|null $source_row
 * @property string|null $source_filename
 * @property string|null $source_submitted_at
 * @property Carbon|null $resolved_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 * @method static Builder|UserNotification newModelQuery()
 * @method static Builder|UserNotification newQuery()
 * @method static Builder|UserNotification query()
 * @method static Builder|UserNotification whereCreatedAt($value)
 * @method static Builder|UserNotification whereId($value)
 * @method static Builder|UserNotification whereMessage($value)
 * @method static Builder|UserNotification whereResolvedAt($value)
 * @method static Builder|UserNotification whereRegisteredAt($value)
 * @method static Builder|UserNotification whereUpdatedAt($value)
 * @method static Builder|UserNotification whereUserId($value)
 * @method static Builder|UserNotification whereSource($value)
 * @method static Builder|UserNotification whereSourceFilename($value)
 * @method static Builder|UserNotification whereSourceRow($value)
 * @method static Builder|UserNotification whereSourceSubmittedAt($value)
 * @mixin Eloquent
 * @method static \Database\Factories\UserNotificationFactory factory(...$parameters)
 */
class UserNotification extends Model
{
    use HasFactory;
    use Encrypted;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'message',
        'registered_at',
        'source',
        'source_row',
        'source_filename',
        'source_submitted_at',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'registered_at',
        'resolved_at',
    ];

    /**
     * Attributes to be encrypted with sodium secretbox at rest.
     *
     * @var string[]
     */
    protected $encrypted = [
        'message',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return string
     */
    public function getLocalizedRegisteredAt(): string
    {
        /** @var Carbon $dateTime */
        $dateTime = Carbon::createFromFormat('Y-m-d H:i:s', $this->registered_at);
        return ucfirst($dateTime->isoFormat('LLLL'));
    }

    /**
     * @param string $key
     * @return string
     * @throws SodiumException
     */
    public function getLocalizedEncryptedMessage(string $key): string
    {
        $message = [];
        foreach (json_decode($this->message) as $field => $value) {
            /** @var string $fieldName */
            $fieldName = __($field);
            $message[$fieldName] =  $field === 'message' ? __($value) : $value;
        }
        /** @var string $message */
        $message = json_encode($message);
        $encrypted = sodium_bin2hex(
            sodium_crypto_box_seal(
                $message,
                sodium_hex2bin($key)
            )
        );
        sodium_memzero($message);
        return $encrypted;
    }
}
