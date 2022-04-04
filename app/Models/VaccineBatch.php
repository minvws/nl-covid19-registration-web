<?php

declare(strict_types=1);

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * App\Models\VaccineBatch
 *
 * @property int $id
 * @property string $hpk_code
 * @property string $product_name
 * @property string $lot_number
 * @property Carbon $entry_date
 * @property Carbon $expiration_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|VaccineBatch newModelQuery()
 * @method static Builder|VaccineBatch newQuery()
 * @method static Builder|VaccineBatch query()
 * @method static Builder|VaccineBatch whereCreatedAt($value)
 * @method static Builder|VaccineBatch whereEntryDate($value)
 * @method static Builder|VaccineBatch whereExpirationDate($value)
 * @method static Builder|VaccineBatch whereHpkCode($value)
 * @method static Builder|VaccineBatch whereId($value)
 * @method static Builder|VaccineBatch whereLotNumber($value)
 * @method static Builder|VaccineBatch whereProductName($value)
 * @method static Builder|VaccineBatch whereUpdatedAt($value)
 * @mixin Eloquent
 */
class VaccineBatch extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'hpk_code', // HPK code according to the G-standard
        'product_name', // Name of the product according to the G-standard
        'lot_number', // Lotnumber / batchnumber according to the supplier
        'entry_date', // Date the charge has been added to the RIVM COVID system CIMS
        'expiration_date' // Expiration date of the batch / charge
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var string[]
     */
    protected $dates = [
        'entry_date',
        'expiration_date'
    ];
}
