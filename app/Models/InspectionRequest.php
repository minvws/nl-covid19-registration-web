<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\SmimeCast;
use Carbon\Carbon;
use Eloquent;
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
 *
 * @property string $id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $requester
 * @property string $keyid_client
 * @property string $keyid_server
 * @property string $request
 * @property string $response
 * @mixin Eloquent
 */
final class InspectionRequest extends Model
{
    use HasFactory;
    use HasUuid;
    use HasClientSidePublicKey;
    use HasServerSidePublicKey;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'requester' => SmimeCast::class,
        'request' => SmimeCast::class,
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function (InspectionRequest $request) {
                if (!Auth::check()) {
                    throw new ErrorException('Only authenticated Users can file an Inspection Request.');
                }

                $requester = Auth::getUser();

                if ($requester) {
                    $request->requester = $requester->getAttribute('email');
                }
            }
        );
    }
}
