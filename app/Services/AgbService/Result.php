<?php

declare(strict_types=1);

namespace App\Services\AgbService;

class Result
{
    public const TYPE_BRANCH = 'branch';
    public const TYPE_COMPANY = 'company';
    public const TYPE_CARETAKER = 'caretaker';

    protected string $code;
    protected string $type;
    protected array $info;
    protected bool $valid;

    public function __construct(string $code, string $type, array $info, bool $valid)
    {
        $this->code = $code;
        $this->type = $type;
        $this->info = $info;
        $this->valid = $valid;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getInfo(): array
    {
        return $this->info;
    }

    public function isValid(): bool
    {
        return $this->valid;
    }
}
