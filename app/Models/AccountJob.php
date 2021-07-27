<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use Eloquent;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\AccountJob
 *
 * @property int $id
 * @property string $email
 * @property string $user_table
 * @property string $job_type
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $resolved_at
 * @method static Builder|AccountJob newModelQuery()
 * @method static Builder|AccountJob newQuery()
 * @method static Builder|AccountJob query()
 * @method static Builder|AccountJob whereCreatedAt($value)
 * @method static Builder|AccountJob whereUpdatedAt($value)
 * @mixin Eloquent
 * @method static Builder|AccountJob whereId($value)
 */
class AccountJob extends Model
{
    use HasFactory;
    use HasUuid;

    /**
     * @var bool
     */
    public $timestamps = false;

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
        'email',
        'user_table',
        'job_type'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var string[]
     */
    protected $casts = [
        'resolved_at' => 'datetime'
    ];
}
