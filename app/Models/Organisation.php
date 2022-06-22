<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\Encrypted;
use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * App\Models\Organisation
 *
 * @property string $id
 * @property string $label
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $agb_code
 * @property-read Collection|User[] $users
 * @method static \Database\Factories\OrganisationFactory factory(...$parameters)
 * @method static Builder|Organisation newModelQuery()
 * @method static Builder|Organisation newQuery()
 * @method static Builder|Organisation query()
 * @method static Builder|Organisation whereAgbCode($value)
 * @method static Builder|Organisation whereCreatedAt($value)
 * @method static Builder|Organisation whereId($value)
 * @method static Builder|Organisation whereLabel($value)
 * @method static Builder|Organisation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Organisation extends Model
{
    use Encrypted;
    use HasUuid;
    use HasFactory;

    /**
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'id',
        'label',
        'agb_code',
    ];

    /**
     * Attributes to be encrypted with sodium secretbox at rest.
     *
     * @var string[]
     */
    protected $encrypted = [
        'label',
    ];

    /**
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
