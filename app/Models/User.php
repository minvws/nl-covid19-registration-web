<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Casts\LowerCast;
use App\Models\Traits\Encrypted;
use Eloquent;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
use Kyslik\ColumnSortable\Sortable;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\TwoFactorAuthenticatable;
use MinVWS\AuditLogger\Contracts\LoggableUser;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property mixed|string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property bool $is_admin
 * @property bool $onboarded
 * @property Carbon|string|null $password_updated_at
 * @property int|null $created_by
 * @property bool $active
 * @property Carbon|null $last_login_at
 * @property bool $synchronised
 * @property string|null $synchronised_at
 * @property string|null $organisation_id
 * @property-read User|null $createdBy
 * @property-read Collection|User[] $createdUsers
 * @property-read int|null $created_users_count
 * @property-read Collection|\App\Models\GeneralNotification[] $generalNotifications
 * @property-read int|null $general_notifications_count
 * @property-read string|null $uzi_number
 * @property-read DatabaseNotificationCollection|DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Organisation|null $organisation
 * @property-read Collection|\App\Models\UziWhitelist[] $uziWhitelists
 * @property-read int|null $uzi_whitelists_count
 * @method static \Database\Factories\UserFactory factory(...$parameters)
 * @method static Builder|User newModelQuery()
 * @method static Builder|User newQuery()
 * @method static Builder|User query()
 * @method static Builder|User whereActive($value)
 * @method static Builder|User whereCreatedAt($value)
 * @method static Builder|User whereCreatedBy($value)
 * @method static Builder|User whereEmail($value)
 * @method static Builder|User whereEmailVerifiedAt($value)
 * @method static Builder|User whereId($value)
 * @method static Builder|User whereIsAdmin($value)
 * @method static Builder|User whereLastLoginAt($value)
 * @method static Builder|User whereName($value)
 * @method static Builder|User whereOnboarded($value)
 * @method static Builder|User whereOrganisationId($value)
 * @method static Builder|User wherePassword($value)
 * @method static Builder|User wherePasswordUpdatedAt($value)
 * @method static Builder|User whereRememberToken($value)
 * @method static Builder|User whereSynchronised($value)
 * @method static Builder|User whereSynchronisedAt($value)
 * @method static Builder|User whereTwoFactorRecoveryCodes($value)
 * @method static Builder|User whereTwoFactorSecret($value)
 * @method static Builder|User whereUpdatedAt($value)
 * @method static Builder|User sortable($defaultParameters = null)
 * @mixin Eloquent
 */
class User extends Authenticatable implements LoggableUser, CanResetPassword
{
    use HasFactory;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use Encrypted;
    use Sortable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'password_updated_at',
        'is_admin',
        'onboarded',
        'active',
        'created_by',
        'organisation_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var  array<int, string>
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
     * @var  array<string, string>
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
        /** @var string $profilePassphrase */
        $profilePassphrase = env('PROFILE_PASSPHRASE', '');
        $sha = hash_hmac('sha256', $this->email, $profilePassphrase);

        return substr($sha, 0, 8);
    }

    /**
     * @return BelongsTo
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function generalNotifications(): BelongsToMany
    {
        return $this->belongsToMany(GeneralNotification::class);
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

    public function canChangePassword(): bool
    {
        return $this->isUziUser() == false;
    }

    public function hasActiveAdmin(): bool
    {
        /** @var User|null $admin */
        $admin = self::find($this->created_by);
        return $admin && $admin->active;
    }

    public function getUziNumberAttribute(): ?string
    {
        if ($this->isUziUser() == false) {
            return null;
        }

        return Str::before($this->email, '@uzi.pas');
    }

    public function getAuditId(): string
    {
        return (string) $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return array<mixed|string>
     */
    public function getRoles(): array
    {
        $roles = [];

        if ($this->is_admin) {
            $roles[] = 'admin';
        }

        if ($this->isUziUser()) {
            $roles[] = 'uzi_user';
        }

        $roles[] = 'user';

        return $roles;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
