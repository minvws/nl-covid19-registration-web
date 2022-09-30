<?php

declare(strict_types=1);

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
 * @property string $id
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string $email
 * @property mixed|null $response_data
 * @property Carbon|null $resolved_at
 * @property string $user_table
 * @property string $job_type
 * @property bool $failed
 * @method static Builder|AccountJob newModelQuery()
 * @method static Builder|AccountJob newQuery()
 * @method static Builder|AccountJob query()
 * @method static Builder|AccountJob whereCreatedAt($value)
 * @method static Builder|AccountJob whereEmail($value)
 * @method static Builder|AccountJob whereFailed($value)
 * @method static Builder|AccountJob whereId($value)
 * @method static Builder|AccountJob whereJobType($value)
 * @method static Builder|AccountJob whereResolvedAt($value)
 * @method static Builder|AccountJob whereResponseData($value)
 * @method static Builder|AccountJob whereUpdatedAt($value)
 * @method static Builder|AccountJob whereUserTable($value)
 * @mixin Eloquent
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
     * @var array<string, string>
     */
    protected $casts = [
        'resolved_at' => 'datetime',
    ];
}
