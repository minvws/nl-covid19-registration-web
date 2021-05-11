<?php

declare(strict_types=1);

namespace App\Models;

use App\Exceptions\InspectionRequestCreationException;
use App\Models\Casts\SmimeCast;
use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use ErrorException;
use Auth;
use App\Models\Traits\HasClientSidePublicKey;
use App\Models\Traits\HasServerSidePublicKey;
use App\Models\Traits\HasUuid;

/**
 * App\Models\InspectionRequest
 *
 * @author Pauline Vos <info@pauline-vos.nl>
 * @property string $id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $requester
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $request
 * @property string $response
 * @method static Builder|Vaccination newModelQuery()
 * @method static Builder|Vaccination newQuery()
 * @method static Builder|Vaccination query()
 * @method static Builder|Vaccination whereId($value)
 * @mixin Eloquent
 * @method static Builder|InspectionRequest whereCreatedAt($value)
 * @method static Builder|InspectionRequest whereKeyidClient($value)
 * @method static Builder|InspectionRequest whereKeyidServer($value)
 * @method static Builder|InspectionRequest whereRequest($value)
 * @method static Builder|InspectionRequest whereRequester($value)
 * @method static Builder|InspectionRequest whereResponse($value)
 * @method static Builder|InspectionRequest whereUpdatedAt($value)
 */
final class InspectionRequest extends Model
{
    use HasFactory;
    use HasUuid;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    protected $primaryKey = 'id';

    protected $fillable = [
        'request',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'request' => SmimeCast::class,
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function (InspectionRequest $request) {
                $user = Auth::user();
                if (!$user instanceof User) {
                    throw InspectionRequestCreationException::notLoggedIn();
                }

                $request->requester = $user->email;
            }
        );
    }
}
