<?php

declare(strict_types=1);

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
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $dossier_id
 * @property SmimeCast $registration
 * @property bool $synchronised
 * @property Carbon|null $synchronised_at
 * @property string|null $bsn_external
 * @method static Builder|Dossier newModelQuery()
 * @method static Builder|Dossier newQuery()
 * @method static Builder|Dossier query()
 * @method static Builder|Dossier whereBsnExternal($value)
 * @method static Builder|Dossier whereCreatedAt($value)
 * @method static Builder|Dossier whereDossierId($value)
 * @method static Builder|Dossier whereId($value)
 * @method static Builder|Dossier whereKeyidClient($value)
 * @method static Builder|Dossier whereKeyidServer($value)
 * @method static Builder|Dossier whereRegistration($value)
 * @method static Builder|Dossier whereSynchronised($value)
 * @method static Builder|Dossier whereSynchronisedAt($value)
 * @method static Builder|Dossier whereUpdatedAt($value)
 * @mixin Eloquent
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
        'dossier_id',
        'bsn_external',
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
