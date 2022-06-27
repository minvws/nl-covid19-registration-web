<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * App\Models\GeneralNotification
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string|null $category
 * @property string|null $notification_class
 * @property Carbon|null $start_date
 * @property Carbon|null $end_date
 * @property bool $needs_confirmation
 * @property bool $is_enabled
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $purified_description
 * @property-read string $readable_category
 * @property-read string $readable_notification_class
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $users
 * @property-read int|null $users_count
 * @method static Builder|GeneralNotification current(?\Illuminate\Support\Carbon $carbon = null)
 * @method static Builder|GeneralNotification disabled()
 * @method static Builder|GeneralNotification enabled()
 * @method static \Database\Factories\GeneralNotificationFactory factory(...$parameters)
 * @method static Builder|GeneralNotification newModelQuery()
 * @method static Builder|GeneralNotification newQuery()
 * @method static Builder|GeneralNotification query()
 * @method static Builder|GeneralNotification whereCategory($value)
 * @method static Builder|GeneralNotification whereCreatedAt($value)
 * @method static Builder|GeneralNotification whereCreatedBy($value)
 * @method static Builder|GeneralNotification whereDescription($value)
 * @method static Builder|GeneralNotification whereEndDate($value)
 * @method static Builder|GeneralNotification whereId($value)
 * @method static Builder|GeneralNotification whereIsEnabled($value)
 * @method static Builder|GeneralNotification whereNeedsConfirmation($value)
 * @method static Builder|GeneralNotification whereNotificationClass($value)
 * @method static Builder|GeneralNotification whereStartDate($value)
 * @method static Builder|GeneralNotification whereTitle($value)
 * @method static Builder|GeneralNotification whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GeneralNotification extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'title',
        'description',
        'category',
        'notification_class',
        'start_date',
        'end_date',
        'needs_confirmation',
        'is_enabled',
        'created_by',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var string[]
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'needs_confirmation' => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function scopeDisabled(Builder $query): Builder
    {
        return $query->where('is_enabled', false);
    }

    public function scopeCurrent(Builder $query, ?Carbon $carbon = null): Builder
    {
        if (!$carbon) {
            $carbon = now();
        }

        return $query
            ->where('is_enabled', true)
            ->where(function (Builder $query) use ($carbon) {
                $query
                    ->whereNull('start_date')
                    ->orWhere('start_date', '<=', $carbon);
            })
            ->where(function (Builder $query) use ($carbon) {
                $query
                    ->whereNull('end_date')
                    ->orWhere('end_date', '>=', $carbon);
            })
            ->where(function (Builder $query) {
                $query
                    ->where('needs_confirmation', false)
                    ->when(Auth::id(), function (Builder $query, $value) {
                        $query->orWhereDoesntHave('users', function (Builder $query) use ($value) {
                            $query->where('id', $value);
                        });
                    });
            });
    }

    public function getPurifiedDescriptionAttribute(): string
    {
        return nl2br(htmlentities($this->description, ENT_NOQUOTES | ENT_SUBSTITUTE));
    }

    public function getReadableCategoryAttribute(): string
    {
        return self::possibleCategories()[$this->category] ?? '';
    }

    public function getReadableNotificationClassAttribute(): string
    {
        return self::possibleNotificationClasses()[$this->notification_class] ?? '';
    }

    public static function possibleCategories(): array
    {
        return [
            'malfunction' => __('Malfunction'),
            'maintenance' => __('Maintenance'),
            'other' => __('Other'),
        ];
    }

    public static function possibleNotificationClasses(): array
    {
        return [
            'explanation' => __('Explanation'),
            'warning' => __('Warning'),
            'error' => __('Error'),
            'confirmation' => __('Confirmation'),
        ];
    }
}
