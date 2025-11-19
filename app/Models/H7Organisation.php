<?php

declare(strict_types=1);

namespace App\Models;

use App\Http\Requests\Signup\OrganisationRequest;
use App\Models\Traits\Encrypted;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Ramsey\Uuid\Uuid;

/**
 * App\Models\Organisation
 *
 * @author jthijssen@noxlogic.nl
 *
 * Organisations do not leave the environment to other systems. It is used solely to populate
 * request information by physicians that register with an OTP code.
 *
 * @property string $id
 * @property string $company
 * @property string $commerce_number
 * @property string $zipcode
 * @property string $house_number
 * @property mixed $contact
 * @property string $expected_vaccinations
 * @property mixed $kvk_info
 * @property mixed $bag_info
 * @property bool $confirmed
 * @property Carbon $created_at
 * @property-read Collection|Otp[] $otps
 * @property-read int|null $otps_count
 * @method static Builder|Organisation newModelQuery()
 * @method static Builder|Organisation newQuery()
 * @method static Builder|Organisation query()
 * @method static Builder|Organisation whereBagInfo($value)
 * @method static Builder|Organisation whereCommerceNumber($value)
 * @method static Builder|Organisation whereCompany($value)
 * @method static Builder|Organisation whereConfirmed($value)
 * @method static Builder|Organisation whereContact($value)
 * @method static Builder|Organisation whereCreatedAt($value)
 * @method static Builder|Organisation whereExpectedVaccinations($value)
 * @method static Builder|Organisation whereHouseNumber($value)
 * @method static Builder|Organisation whereId($value)
 * @method static Builder|Organisation whereKvkInfo($value)
 * @method static Builder|Organisation whereZipcode($value)
 * @mixin Eloquent
 */
class H7Organisation extends Model
{
    use HasFactory;
    use Encrypted;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    /**
     * Indicates if the model should be timestamped for updated_at field.
     * Set to null to disable the updated_at timestamp column for this model.
     *
     * @var string|null
     */
    public const UPDATED_AT = null;

    /** @var string */
    public $table = 'h7_organisations';

    /** @var string[] */
    public array $encrypted = [
        'company',
        'category',
        'commerce_number',
        'zipcode',
        'house_number',
        'contact',
        'kvk_info',
        'bag_info',
        'signatory_name',
        'signatory_email',
        'signatory_phone',
    ];

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'company',
        'category',
        'commerce_number',
        'zipcode',
        'house_number',
        'contact',
        'kvk_info',
        'bag_info',
        'confirmed',
        'expected_vaccinations',
        'signatory_name',
        'signatory_email',
        'signatory_phone',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'contact' => 'array',
        'kvk_info' => 'json',
        'bag_info' => 'json',
        'created_at' => 'datetime',
    ];

    /**
     * Attach crypto info when created.
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(
            function (H7Organisation $organisation) {
                $organisation->created_at = Carbon::Now();
                $organisation->id = (string)Uuid::uuid4();
            }
        );
    }

    /**
     * @param OrganisationRequest $request
     * @param array $kvkResult
     * @param array $bagResult
     * @return self
     */
    public static function createFromRequest(
        OrganisationRequest $request,
        array $kvkResult,
        array $bagResult
    ): H7Organisation {
        return self::create([
            'company' => $request->get('company'),
            'category' => $request->get('category'),
            'commerce_number' => $request->get('commerce_number'),
            'zipcode' => $request->get('zipcode'),
            'house_number' => $request->get('house_number'),
            'contact' => $request->get('contact'),
            'expected_vaccinations' => $request->get('expected_vaccinations'),
            'kvk_info' => $kvkResult,
            'bag_info' => $bagResult['_embedded']['zoekresultaten'][0] ?? [],
            'signatory_name' => $request->get('signatory_name'),
            'signatory_email' => $request->get('signatory_email'),
            'signatory_phone' => $request->get('signatory_phone'),
        ]);
    }

    /**
     * @return HasMany
     */
    public function otps(): HasMany
    {
        return $this->hasMany(Otp::class);
    }
}
