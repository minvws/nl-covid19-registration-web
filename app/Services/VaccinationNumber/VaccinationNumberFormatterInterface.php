<?php

declare(strict_types=1);

namespace App\Services\VaccinationNumber;

interface VaccinationNumberFormatterInterface
{
    public function format(int $number): string;
}
