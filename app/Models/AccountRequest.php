<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\SmimeCast;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\AccountRequest
 *
 * @author jthijssen@noxlogic.nl
 * @property string $request
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $synchronised_at
 * @property bool $synchronised
 * @property-read Collection|Otp[] $otps
 * @property-read int|null $otps_count
 * @property-write mixed $registration
 * @method static Builder|AccountRequest newModelQuery()
 * @method static Builder|AccountRequest newQuery()
 * @method static Builder|AccountRequest query()
 * @method static Builder|AccountRequest whereKeyidClient($value)
 * @method static Builder|AccountRequest whereKeyidServer($value)
 * @method static Builder|AccountRequest whereRequest($value)
 * @method static Builder|AccountRequest whereSynchronised($value)
 * @method static Builder|AccountRequest whereSynchronisedAt($value)
 * @mixin Eloquent
 */
class AccountRequest extends Model
{
    use HasFactory;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    /** @var bool */
    public $timestamps = false;

    /** @var bool */
    public $incrementing = false;

    /** @var string */
    public $table = 'account_requests';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'registration',
    ];

    protected $casts = [
        'registration' => SmimeCast::class,
    ];

    /**
     * @return HasMany
     */
    public function otps(): HasMany
    {
        return $this->hasMany(Otp::class);
    }
}
