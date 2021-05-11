<?php

namespace App\Models;

use App;
use Auth;
use Eloquent;
use ErrorException;
use App\Models\Casts\SmimeCast;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use App\Models\Traits\HasUuid;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Dossier
 *
 * @property string $id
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
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string $dossier_id
 * @method static Builder|Dossier whereCreatedAt($value)
 * @method static Builder|Dossier whereDossierId($value)
 * @method static Builder|Dossier whereUpdatedAt($value)
 */
class Dossier extends Model
{
    use HasFactory;
    use HasUuid;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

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
        'dossier_id'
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
            throw new ErrorException('Only Authenticated Users can register a medical dossier');
        }
    }
}
