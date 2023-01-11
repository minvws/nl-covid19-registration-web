<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\VaccineBatch;
use Illuminate\Support\Collection;

class VaccinationBatchService
{
    protected ?Collection $vaccinationBatches = null;

    /**
     * @return Collection<array-key, VaccineBatch>
     */
    public function getVaccinationBatches(): Collection
    {
        if ($this->vaccinationBatches !== null) {
            return $this->vaccinationBatches;
        }

        $this->vaccinationBatches = VaccineBatch::orderBy('entry_date', 'ASC')->get();
        return $this->vaccinationBatches;
    }

    public function getVaccineProductNames(): Collection
    {
        return $this->getVaccinationBatches()
            ->mapWithKeys(fn($batch) => [$batch->product_name => $batch->product_name . ' (' . $batch->hpk_code . ')']);
    }
}
