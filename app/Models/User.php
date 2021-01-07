<?php

namespace App\Models;

use App\Models\Traits\Encrypted;
use Eloquent;
use Exception;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use RuntimeException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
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
        'is_admin',
        'created_by',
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
        'email_verified_at' => 'datetime',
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
     * Get the two factor authentication QR code URL.
     * We don't use full email but only the part before the @.
     *
     * @return string
     */
    public function twoFactorQrCodeUrl(): string
    {
        return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
            config('app.name'),
            substr($this->email, 0, (int)strpos($this->email,'@')),
            decrypt((string)$this->two_factor_secret)
        );
    }

    /**
     * @return HasMany
     */
    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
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
    public function createdBy()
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
     * Generate xkcd style password from resources/lang/{locale}/wordlist.txt
     * http://xkcd.com/936/
     *
     * @return string
     * @throws RuntimeException
     * @throws Exception
     */
    public static function password(): string
    {
        $lines = file(resource_path('lang/'.config('app.locale').'/wordlist.txt'), FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            throw new RuntimeException('Wordlist not found!');
        }
        $length = count($lines);
        $pw = '';
        for ($i = 1; $i <= 4; $i++) {
            $plain = false;
            while (!$plain) {
                $key = random_int(0, $length - 1);
                if ((preg_match("/^[a-zA-Z0-9\-]+$/", $lines[$key]) == 1)) {
                    $plain = true;
                    $pw = $pw . ucwords($lines[$key]);
                }
            }
        }
        return $pw;
    }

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
            }
        );
    }

    /**
     * @param string $value
     * @return void
     */
    public function setEmailAttribute(string $value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    /**
     * @param string $value
     * @return string
     */
    public function getEmailAttribute(string $value): string
    {
        return strtolower($value);
    }
}
