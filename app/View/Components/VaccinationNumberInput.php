<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Services\VaccinationNumber\VaccinationNumberFormatterInterface;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class VaccinationNumberInput extends Component
{
    protected VaccinationNumberFormatterInterface $formatter;

    public function __construct(
        public int $number = 0,
        public string $text = '',
        public string $numberPrefix = '',
        public bool $checked = false,
        public bool $appendNumberInLabel = false,
    ) {
        $this->formatter = app(VaccinationNumberFormatterInterface::class);
    }

    /**
     * Get the view / contents that represents the component.
     *
     * @return Application|Factory|View|\Illuminate\View\View
     */
    public function render()
    {
        return view('components.vaccination-number-input');
    }

    public function formattedNumber(): string
    {
        if ($this->number === 0) {
            return '';
        }

        return ucfirst($this->formatter->format($this->number));
    }

    public function value(): string
    {
        return $this->numberPrefix . $this->number;
    }

    public function paddedNumber(): string
    {
        return sprintf('%02d', $this->number);
    }

    public function label(): string
    {
        return $this->formattedNumber()
            . ($this->text ? ' ' . $this->text : '')
            . ($this->appendNumberInLabel ? ' (' . $this->numberPrefix . $this->paddedNumber() . ')' : '');
    }
}
