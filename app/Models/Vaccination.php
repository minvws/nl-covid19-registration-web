<?php

namespace App\Models;

use Eloquent;
use ErrorException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * App\Models\Vaccination
 *
 * @author annejan@noprotocol.nl
 * @property int $id
 * @property string $registration
 * @property string $keyid_server
 * @property string $keyid_client
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @method static Builder|Vaccination newModelQuery()
 * @method static Builder|Vaccination newQuery()
 * @method static Builder|Vaccination query()
 * @method static Builder|Vaccination whereId($value)
 * @method static Builder|Vaccination whereRegistration($value)
 * @method static Builder|Vaccination whereKeyidClient($value)
 * @method static Builder|Vaccination whereKeyidServer($value)
 * @method static Builder|Vaccination whereSynchronisedAt($value)
 * @method static Builder|Vaccination whereSynchronised($value)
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
     * @var string
     */
    protected $primaryKey = "id";
    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'registration',
        'keyid_client',
        'keyid_server',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'synchronised_at'
    ];

    /**
     * Attach user and crypto info when created.
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (Vaccination $vaccination) {
                if (!Auth::check() && !App::environment('local')) {
                    throw new ErrorException('Only Authenticated Users can register a Vaccination');
                }
                $vaccination->keyid_client = sodium_bin2hex(
                    sodium_crypto_generichash(
                        base64_decode(
                            config('crypto.pubkey_client')
                        )
                    )
                );
                /** @var array $info */
                $info = openssl_x509_parse(
                    (string)file_get_contents(
                        config('crypto.certificate_recipient')
                    )
                );
                $vaccination->keyid_server = $info['serialNumberHex'];
            }
        );
    }

    /**
     * @param string $value
     * @return void
     * @throws RuntimeException
     */
    public function setRegistrationAttribute(string $value) {
        $descriptor_spec = [
            ["pipe", "r"],
            ["pipe", "w"],
            ["pipe", "w"],
        ];
        $cmd = 'openssl cms -stream -encrypt -aes-256-cbc -outform PEM '.config('crypto.certificate_recipient');
        $process = proc_open($cmd, $descriptor_spec, $pipes);
        if (is_resource($process)) {
            fwrite($pipes[0], $value);
            fclose($pipes[0]);
            $encryptedValue = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            $error = stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            if (proc_close($process) !== 0) {
                throw new RuntimeException((string)$error);
            }
            if (!empty($error)) {
                Log::error($error);
            }
        } else {
            throw new RuntimeException('Cryptographic Message Syntax Encryption error!');
        }
        $this->attributes['registration'] = $encryptedValue;
    }
}
