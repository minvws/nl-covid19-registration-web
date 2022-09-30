<?php

declare(strict_types=1);

namespace App\Dto;

class Contact
{
    /** @var string */
    protected $name;
    /** @var string */
    protected $function;

    /**
     * Contact constructor.
     *
     * @param string $name
     * @param string $function
     */
    public function __construct(string $name, string $function)
    {
        $this->name = $name;
        $this->function = $function;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getFunction(): string
    {
        return $this->function;
    }

    /**
     * Not-for-crypto purposes: Doesn't have to be globally unique. Just unique in the current organisation
     * @return string
     */
    public function getId()
    {
        return sha1($this->getName() . $this->getFunction());
    }
}
