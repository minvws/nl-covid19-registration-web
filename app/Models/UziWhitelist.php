<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * App\Models\UziWhitelist
 *
 * @property int $id
 * @property string $uzi_number
 * @property string $name
 * @property int $created_by
 * @property bool $active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $createdBy
 * @method static Builder|UziWhitelist active()
 * @method static Builder|UziWhitelist newModelQuery()
 * @method static Builder|UziWhitelist newQuery()
 * @method static Builder|UziWhitelist query()
 * @method static Builder|UziWhitelist whereActive($value)
 * @method static Builder|UziWhitelist whereCreatedAt($value)
 * @method static Builder|UziWhitelist whereCreatedBy($value)
 * @method static Builder|UziWhitelist whereId($value)
 * @method static Builder|UziWhitelist whereName($value)
 * @method static Builder|UziWhitelist whereUpdatedAt($value)
 * @method static Builder|UziWhitelist whereUziNumber($value)
 * @mixin Eloquent
 */
class UziWhitelist extends Model
{
    use HasFactory;
    use Encrypted;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'uzi_number',
        'name',
        'created_by',
    ];


    /**
     * Attributes to be encrypted with sodium secretbox at rest.
     *
     * @var string[]
     */
    protected $encrypted = [
        'name',
    ];

    /**
     * Attach created
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (UziWhitelist $uziWhitelist) {
                $loggedInUser = Auth::user();
                if (is_null($loggedInUser)) {
                    // User is created by a non-logged in user
                    return;
                }
                $uziWhitelist->created_by = $loggedInUser->id;
            }
        );
    }

    /**
     * @return BelongsTo
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }
}
