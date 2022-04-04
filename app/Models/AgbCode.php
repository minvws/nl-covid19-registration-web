<?php

declare(strict_types=1);

namespace App\Models;

use Eloquent;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\AgbCode
 *
 * @property int $id
 * @property string $code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|AgbCode newModelQuery()
 * @method static Builder|AgbCode newQuery()
 * @method static Builder|AgbCode query()
 * @method static Builder|AgbCode whereCreatedAt($value)
 * @method static Builder|AgbCode whereCode($value)
 * @method static Builder|AgbCode whereUpdatedAt($value)
 * @mixin Eloquent
 * @method static Builder|AgbCode whereId($value)
 */
class AgbCode extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'code'
    ];
}
