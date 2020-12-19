<?php

namespace App\Models;

use Eloquent;
use ErrorException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use gnupg;
use Illuminate\Support\Facades\Crypt;

/**
 * App\Models\Vaccination
 *
 * @property int $id
 * @property string $registration
 * @property string $keyid_server
 * @property string $keyid_client
 * @property Carbon|null $created_at
 * @property Carbon|null $synchronised_at
 * @method static Builder|Vaccination newModelQuery()
 * @method static Builder|Vaccination newQuery()
 * @method static Builder|Vaccination query()
 * @method static Builder|Vaccination whereId($value)
 * @method static Builder|Vaccination whereRegistration($value)
 * @method static Builder|Vaccination whereKeyidClient($value)
 * @method static Builder|Vaccination whereKeyidServer($value)
 * @method static Builder|Vaccination whereCreatedAt($value)
 * @method static Builder|Vaccination whereSynchronisedAt($value)
 * @mixin Eloquent
 */
class Vaccination extends Model
{
    use HasFactory;

    /**
     * @var bool
     */
    public $timestamps = false;

    /**
     * @var gnupg
     */
    private $gpg;
    /**
     * @var array
     */
    private $info;

    /**
     * The attributes that are to be encrypted at rest but available in the model.
     *
     * @var string[]
     */
    protected $encrypt = [
        'created_at',
        'synchronised_at',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
    ];

    public function __construct(array $attributes = [])
    {
        $this->gpg = new gnupg();
        $this->info = $this->gpg->import(config('crypto.pubkey_server'));
        parent::__construct($attributes);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'registration',
        'keyid_client',
        'keyid_server',
    ];

    /**
     * Attach user and crypto info when created.
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (Vaccination $vaccination) {
                if (!Auth::check()) {
                    throw new ErrorException('Only Authenticated Users can register a Vaccination');
                }
                $vaccination->keyid_client = sodium_bin2hex(
                    sodium_crypto_generichash(
                        base64_decode(
                            config('crypto.pubkey_client')
                        )
                    )
                );
                $gpg = new gnupg();
                $info = $gpg->import(config('crypto.pubkey_server'));
                $vaccination->keyid_server = $info['fingerprint'];
                $vaccination->created_at = $vaccination->freshTimestamp();
            }
        );
    }

    /**
     * @param string $value
     * @return void
     */
    public function setRegistrationAttribute(string $value) {
        $this->gpg->addencryptkey($this->info['fingerprint']);
        $this->attributes['registration'] = $this->gpg->encrypt($value);
    }

    /**
     * @param string $key
     * @return mixed
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        if (in_array($key, $this->encrypt) && $value !== null) {
            $value = Crypt::decrypt($value);
            return $value;
        }
        return $value;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        if (in_array($key, $this->encrypt)) {
            $value = Crypt::encrypt($value);
        }
        return parent::setAttribute($key, $value);
    }
}
