<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use gnupg;

/**
 * App\Models\Vaccination
 *
 * @property int $id
 * @property string $bsn
 * @property string $serial
 * @property string $note
 * @property string $location
 * @property int $user_id
 * @property string $keyid_server
 * @property string $keyid_client
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 * @method static Builder|Vaccination newModelQuery()
 * @method static Builder|Vaccination newQuery()
 * @method static Builder|Vaccination query()
 * @method static Builder|Vaccination whereBsn($value)
 * @method static Builder|Vaccination whereCreatedAt($value)
 * @method static Builder|Vaccination whereId($value)
 * @method static Builder|Vaccination whereNote($value)
 * @method static Builder|Vaccination whereSerial($value)
 * @method static Builder|Vaccination whereUpdatedAt($value)
 * @method static Builder|Vaccination whereUserId($value)
 * @method static Builder|Vaccination whereKeyidClient($value)
 * @method static Builder|Vaccination whereKeyidServer($value)
 * @method static Builder|Vaccination whereLocation($value)
 * @mixin Eloquent
 */
class Vaccination extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'bsn',
        'serial',
        'note',
        'location',
        'keyid_client',
        'keyid_server',
        'user_id',
    ];

    /**
     * Attach user and crypto info when created.
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (Vaccination $vaccination) {
                if ($vaccination->user_id === null) {
                    /** @var User $user */
                    $user = Auth::guard()->user();
                    $vaccination->user()->associate($user);
                }
                $vaccination->keyid_client = sodium_bin2hex(
                    sodium_crypto_generichash(
                        base64_decode(
                            env('PUBKEY_CLIENT')
                        )
                    )
                );
                $gpg = new gnupg();
                $info = $gpg->import(env('PUBKEY_SERVER'));
                $vaccination->keyid_server = $info['fingerprint'];
            }
        );
    }

    /**
     * @param string $value
     * @return void
     */
    public function setBsnAttribute(string $value) {
        $this->attributes['bsn'] = $this->gpgEncrypt($value);
    }

    /**
     * @param string $value
     * @return void
     */
    public function setSerialAttribute(string $value) {
        $this->attributes['serial'] = $this->gpgEncrypt($value);
    }

    /**
     * @param string $value
     * @return void
     */
    public function setLocationAttribute(string $value) {
        $this->attributes['location'] = $this->gpgEncrypt($value);
    }

    /**
     * @param string $value
     * @return void
     */
    public function setNoteAttribute(string $value) {
        $this->attributes['note'] = $this->gpgEncrypt($value);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param string $value
     * @return string
     */
    private function gpgEncrypt(string $value): string
    {
        $gpg = new gnupg();
        $info = $gpg->import(env('PUBKEY_SERVER'));
        $gpg->addencryptkey($info['fingerprint']);
        return $gpg->encrypt($value);
    }
}
