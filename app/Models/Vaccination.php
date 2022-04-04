<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\SmimeCast;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use Eloquent;
use ErrorException;
use Illuminate\Support\Facades\App;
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
 * @method static \Database\Factories\VaccinationFactory factory(...$parameters)
 */
class Vaccination extends Model
{
    use HasFactory;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    /**
     * Preferred location of changing the default value, but can be overwritten by .env
     *
     * @var int
     */
    public const ZKVI_DATE_OF_VACCINATION_MAX_DAYS_OLD = 7;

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
     * @throws ErrorException
     */
    public static function boot(): void
    {
        parent::boot();

        if (!Auth::check() && !App::environment('local')) {
            throw new ErrorException('Only Authenticated Users can register a Vaccination');
        }
    }
}
