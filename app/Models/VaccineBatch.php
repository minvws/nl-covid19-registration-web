<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
