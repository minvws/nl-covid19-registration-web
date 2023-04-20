<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\HasUuid;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\ViepAuditLog
 *
 * @property string $request
 * @property Carbon $created_at
 * @method static Builder|AuditLog newModelQuery()
 * @method static Builder|AuditLog newQuery()
 * @method static Builder|AuditLog query()
 * @method static Builder|AuditLog whereCreatedAt($value)
 * @method static Builder|AuditLog whereRequest($value)
 * @mixin Eloquent
 */
class ViepAuditLog extends Model
{
    use HasUuid;

    /**
     * @var string
     */
    protected $table = 'viep_audit_logs';

    public $primaryKey = 'id';

    // No timestamps
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'request',
        'created_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
