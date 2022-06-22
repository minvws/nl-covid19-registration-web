<?php

declare(strict_types=1);

namespace App\Services\VaccinationNumber;

use NumberFormatter;

class VaccinationNumberFormatter implements VaccinationNumberFormatterInterface
{
    protected NumberFormatter $formatter;

    public function __construct()
    {
        $this->formatter = new NumberFormatter(app()->getLocale(), NumberFormatter::SPELLOUT);
        $this->formatter->setTextAttribute(NumberFormatter::DEFAULT_RULESET, "%spellout-ordinal");
    }

    public function format(int $number): string
    {
        return $this->formatter->format($number) ?: (string) $number;
    }
}
