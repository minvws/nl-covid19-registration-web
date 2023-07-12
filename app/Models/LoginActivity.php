<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\LoginActivity
 *
 * @property int|null $user_id
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $logged_in_at
 * @property string|null $logged_in_from
 * @property string|null $scope
 * @method static Builder|LoginActivity getCountPerLoggedInFrom()
 * @method static Builder|LoginActivity getCountPerUserId()
 * @method static Builder|LoginActivity newModelQuery()
 * @method static Builder|LoginActivity newQuery()
 * @method static Builder|LoginActivity query()
 * @method static Builder|LoginActivity whereBetweenDatesOrLast7Days(?\Carbon\Carbon $from, ?\Carbon\Carbon $to)
 * @method static Builder|LoginActivity whereIpAddress($value)
 * @method static Builder|LoginActivity whereLoggedInAt($value)
 * @method static Builder|LoginActivity whereLoggedInFrom($value)
 * @method static Builder|LoginActivity whereScope($value)
 * @method static Builder|LoginActivity whereUserId($value)
 * @mixin Eloquent
 */
class LoginActivity extends Model
{
    public const FROM_UZIPAS = 'uzipas';
    public const FROM_UZIPILOT_DIGID = 'uzipilot_digid';
    public const FROM_UZIPILOT_DIGID_MOCK = 'uzipilot_digid_mock';
    public const FROM_UZIPILOT_YIVI = 'uzipilot_yivi';
    public const FROM_UZIPILOT_UZIPAS = 'uzipilot_uzipas';
    public const FROM_USERNAME_PASSWORD = 'username_password';

    public const LOGGED_IN_FROM_LOCATIONS = [
        self::FROM_UZIPAS,
        self::FROM_UZIPILOT_DIGID,
        self::FROM_UZIPILOT_DIGID_MOCK,
        self::FROM_UZIPILOT_YIVI,
        self::FROM_UZIPILOT_UZIPAS,
        self::FROM_USERNAME_PASSWORD,
    ];

    /**
     * @var string
     */
    protected $table = 'login_activity';

    // No PK
    public $primaryKey = null;
    public $incrementing = false;

    // No timestamps
    public $timestamps = false;

    protected $casts = [
        'logged_in_at' => 'datetime'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'ip_address',
        'logged_in_at',
        'logged_in_from',
        'scope',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(
            function (LoginActivity $loginActivity) {
                $loginActivity->scope = "harrie3";
            }
        );
    }

    public static function createForUser(User $user, string $from): LoginActivity
    {
        if (!in_array($from, self::LOGGED_IN_FROM_LOCATIONS, true)) {
            throw new \InvalidArgumentException('Invalid logged in from location');
        }

        return static::create([
            'user_id' => $user->id,
            'ip_address' => app('request')->ip(),
            'logged_in_at' => Carbon::now(),
            'logged_in_from' => $from,
        ]);
    }

    public function scopeGetCountPerLoggedInFrom(Builder $query): Builder
    {
        return $query
            ->selectRaw('logged_in_from, count(logged_in_from) as count')
            ->groupBy('logged_in_from');
    }

    public function scopeGetCountPerUserId(Builder $query): Builder
    {
        return $query
            ->selectRaw('user_id, count(user_id) as count')
            ->groupBy('user_id');
    }

    public function scopeWhereBetweenDatesOrLast7Days(Builder $query, ?Carbon $from, ?Carbon $to): Builder
    {
        if ($from && $to) {
            return $query->whereBetween('logged_in_at', [$from->startOfDay(), $to->endOfDay()]);
        }

        return $query->whereBetween('logged_in_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()]);
    }
}
