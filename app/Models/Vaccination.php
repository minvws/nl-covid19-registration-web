<?php

namespace App\Models;

use App\Models\Casts\SmimeCast;
use Eloquent;
use ErrorException;
use Illuminate\Support\Facades\App;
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

    protected $casts = [
        // When filling registration, it must be encrypted with S/MIME
        'registration' => SmimeCast::class,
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

                $pubKeyClient = base64_decode(config('crypto.pubkey_client'), true);
                if ($pubKeyClient === false) {
                    throw new RuntimeException("EC pubkey invalid");
                }
                $vaccination->keyid_client = sodium_bin2hex(
                    sodium_crypto_generichash($pubKeyClient)
                );

                $certificates = config('crypto.certificates_recipients');
                if (!$certificates) {
                    throw new RuntimeException("No certificates_recipients defined");
                }

                $contents = [];
                foreach ($certificates as $certificate) {
                    $content = file_get_contents($certificate);
                    if ($content === false) {
                        throw new RuntimeException("CMS Certificate not found");
                    }
                    /** @var array $info */
                    $info = openssl_x509_parse($content);
                    $contents[] = $info['serialNumberHex'];
                }

                $vaccination->keyid_server = collect($contents)->join(",");
            }
        );
    }
}
