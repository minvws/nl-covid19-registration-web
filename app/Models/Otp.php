<?php

declare(strict_types=1);

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\Otp
 *
 * OTP is a simple model that will store a (hashed) one-time password to identify a physician to an organisation.
 *
 * @author jthijssen@noxlogic.nl
 * @method static create(array $array)
 * @property int $id
 * @property string $organisation_id
 * @property string $otp_hash
 * @property Carbon $created_at
 * @method static Builder|Otp newModelQuery()
 * @method static Builder|Otp newQuery()
 * @method static Builder|Otp query()
 * @method static Builder|Otp whereCreatedAt($value)
 * @method static Builder|Otp whereId($value)
 * @method static Builder|Otp whereOrganisationId($value)
 * @method static Builder|Otp whereOtpHash($value)
 * @mixin Eloquent
 */
class Otp extends Model
{
    use HasFactory;

    /** @var bool */
    public $timestamps = false;

    /** @var string */
    public $table = 'otp';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'otp_hash',
        'organisation_id',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'created_at',
    ];

    /**
     * Attach crypto info when created.
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (Otp $otp) {
                $otp->created_at = Carbon::Now();
            }
        );
    }
}
