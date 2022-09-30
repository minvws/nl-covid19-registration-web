<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaccineBatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924528',
            'product_name' => 'COVID-19 VACCIN PFIZER INJVLST 0,3ML',
            'lot_number' => 'EJ6795',
            'entry_date' => '2021-01-04',
            'expiration_date' => '2021-04-30',
        ]);
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924528',
            'product_name' => 'COVID-19 VACCIN PFIZER INJVLST 0,3ML',
            'lot_number' => 'EJ6796',
            'entry_date' => '2021-01-04',
            'expiration_date' => '2021-04-30',
        ]);
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924528',
            'product_name' => 'COVID-19 VACCIN PFIZER INJVLST 0,3ML',
            'lot_number' => 'EM0477',
            'entry_date' => '2021-01-11',
            'expiration_date' => '2021-04-30',
        ]);
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924528',
            'product_name' => 'COVID-19 VACCIN PFIZER INJVLST 0,3ML',
            'lot_number' => 'EJ6134',
            'entry_date' => '2021-01-04',
            'expiration_date' => '2021-04-30',
        ]);
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924536',
            'product_name' => 'COVID-19 VACCIN MODERNA INJVLST 0,5ML',
            'lot_number' => '300042698',
            'entry_date' => '2021-01-18',
            'expiration_date' => '2021-06-18',
        ]);
        DB::table('vaccine_batches')->insertOrIgnore([
            'hpk_code' => '2924528',
            'product_name' => 'COVID-19 VACCIN PFIZER INJVLST 0,3ML',
            'lot_number' => 'EJ6788',
            'entry_date' => '2021-01-18',
            'expiration_date' => '2021-04-30',
        ]);
    }
}
