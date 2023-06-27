<?php

declare(strict_types=1);

namespace App\Services\UziPilot;

enum UziPilotLoa: string
{
    case LOW = 'http://eidas.europa.eu/LoA/low';
    case SUBSTANTIAL = 'http://eidas.europa.eu/LoA/substantial';
    case HIGH = 'http://eidas.europa.eu/LoA/high';
}
