<?php

namespace App\Models;

use App\Models\Casts\LowerCast;
use App\Models\Traits\Encrypted;
use Eloquent;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string|null $password_updated_at
 * @property string $password
 * @property string|null $remember_token
 * @property bool $is_admin
 * @property bool $is_auditor
 * @property bool $active
 * @property bool $onboarded
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property int|null $created_by
 * @property-read Team|null $currentTeam
 * @property-read User|null $createdBy
 * @property-read DatabaseNotificationCollection|DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read Collection|UserNotification[] $userNotifications
 * @property-read int|null $user_notifications_count
 * @property-read Collection|User[] $createdUsers
 * @property-read int|null $created_users_count
 * @property-read Collection|UziWhitelist[] $uziWhitelists
 * @property-read int|null $uzi_whitelists_count
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User query()
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereEmailVerifiedAt($value)
 * @method static Builder|User wherePasswordUpdatedAt($value)
 * @method static Builder|User whereCreatedBy($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereName($value)
 * @method static Builder|User wherePassword($value)
 * @method static Builder|User whereIsAdmin($value)
 * @method static Builder|User whereOnboarded($value)
 * @method static Builder|User whereRememberToken($value)
 * @method static Builder|User whereTwoFactorRecoveryCodes($value)
 * @method static Builder|User whereTwoFactorSecret($value)
 * @method static Builder|User whereUpdatedAt($value)
 * @method static Builder|User whereActive($value)
 * @mixin Eloquent
 * @property Carbon|null $last_login_at
 * @property bool $synchronised
 * @property string|null $synchronised_at
 * @method static \Database\Factories\UserFactory factory(...$parameters)
 * @method static Builder|User whereLastLoginAt($value)
 * @method static Builder|User whereSynchronised($value)
 * @method static Builder|User whereSynchronisedAt($value)
 * @property int|null $organisation_id
 * @method static Builder|User whereOrganisationId($value)
 * @property-read \App\Models\Organisation|null $organisation
 */
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use Encrypted;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'password_updated_at',
        'is_admin',
        'is_auditor',
        'onboarded',
        'active',
        'created_by',
        'organisation_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var string[]
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var string[]
     */
    protected $casts = [
        'last_login_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'email' => LowerCast::class,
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
     * User table users
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Attach created
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (User $user) {
                $loggedInUser = Auth::user();
                if (is_null($loggedInUser)) {
                    // User is created by a non-logged in user
                    return;
                }
                $user->created_by = $loggedInUser->id;
                $user->organisation_id = $loggedInUser->organisation_id;
            }
        );
    }

    /**
     * Get the two factor authentication QR code URL.
     * We don't use full email but only the part before the @.
     *
     * @return string
     */
    public function twoFactorQrCodeUrl(): string
    {
        return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
            config('app.name'),
            substr($this->email, 0, (int)strpos($this->email, '@')),
            decrypt((string)$this->two_factor_secret)
        );
    }

    /**
     * @return mixed
     */
    public function userNotifications()
    {
        $ids = array_merge([$this->id], $this->users()->pluck('id')->toArray());

        // Get notifications
        return UserNotification::whereIn('user_id', $ids);
    }

    /**
     * @return bool
     */
    public function hasUnresolvedNotifications(): bool
    {
        return $this
            ->userNotifications()
            ->whereNull('resolved_at')
            ->exists();
    }

    /**
     * @return BelongsTo
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany
     */
    public function createdUsers(): HasMany
    {
        return $this->hasMany(User::class, 'created_by');
    }

    /**
     * @return HasMany
     */
    public function uziWhitelists(): HasMany
    {
        return $this->hasMany(UziWhitelist::class, 'created_by');
    }

    /**
     * @return bool
     */
    public function isUziUser(): bool
    {
        return Str::endsWith($this->email, '@uzi.pas');
    }

    /**
     * @return string
     */
    public function profileId(): string
    {
        $sha = hash_hmac('sha256', $this->email, env('PROFILE_PASSPHRASE'));

        return substr($sha, 0, 8);
    }

    /**
     * @return BelongsTo
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * @return Builder|\Illuminate\Database\Query\Builder
     */
    public function users()
    {
        $queryBuilder = static::query()
            ->select()
            ->from($this->table);

        if ($this->organisation_id) {
            $queryBuilder->where(function ($subQuery) {
                $subQuery->where('created_by', $this->id)->orWhere('organisation_id', $this->organisation_id);
            });
        } else {
            $queryBuilder = $queryBuilder->where('created_by', $this->id);
        }

        return $queryBuilder;
    }
}
