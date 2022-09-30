<?php

declare(strict_types=1);

namespace App\Dto;

use Carbon\Carbon;

/**
 */
class Physician
{
    /** @var string */
    protected $name;
    /** @var string */
    protected $bsn;
    /** @var string */
    protected $email;
    /** @var string */
    protected $phone;
    /** @var string */
    protected $expected_vaccinations;
    /** @var bool */
    protected $signup_with_otp;
    /** @var array */
    protected $metadata;
    /** @var Carbon */
    protected $created_at;
    /** @var string */
    protected $delivery_name;
    /** @var string */
    protected $delivery_zipcode;
    /** @var string */
    protected $delivery_housenumber;
    /** @var array */
    protected $delivery_bag_info;
    /** @var Organisation[]|array */
    protected $organisations = [];

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getBsn(): string
    {
        return $this->bsn;
    }

    /**
     * @param string $bsn
     */
    public function setBsn(string $bsn): void
    {
        $this->bsn = $bsn;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }

    /**
     * @param string $phone
     */
    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    /**
     * @return string
     */
    public function getExpectedVaccinations(): string
    {
        return $this->expected_vaccinations;
    }

    /**
     * @param string $expected_vaccinations
     */
    public function setExpectedVaccinations(string $expected_vaccinations): void
    {
        $this->expected_vaccinations = $expected_vaccinations;
    }

    /**
     * @return bool
     */
    public function isSignupWithOtp(): bool
    {
        return $this->signup_with_otp;
    }

    /**
     * @param bool $signup_with_otp
     */
    public function setSignupWithOtp(bool $signup_with_otp): void
    {
        $this->signup_with_otp = $signup_with_otp;
    }

    /**
     * @return array
     */
    public function getMetadata(): array
    {
        return $this->metadata;
    }

    /**
     * @param string $ip
     * @param string $useragent
     */
    public function setMetadata(string $ip, string $useragent): void
    {
        $this->metadata = [
            'ip' => $ip,
            'useragent' => $useragent,
        ];
    }

    /**
     * @return Carbon
     */
    public function getCreatedAt(): Carbon
    {
        return $this->created_at;
    }

    /**
     * @param Carbon $created_at
     */
    public function setCreatedAt(Carbon $created_at): void
    {
        $this->created_at = $created_at;
    }

    /**
     * @return string
     */
    public function getDeliveryName(): string
    {
        return $this->delivery_name;
    }

    /**
     * @param string $delivery_name
     */
    public function setDeliveryName(string $delivery_name): void
    {
        $this->delivery_name = $delivery_name;
    }

    /**
     * @return string
     */
    public function getDeliveryZipcode(): string
    {
        return $this->delivery_zipcode;
    }

    /**
     * @param string $delivery_zipcode
     */
    public function setDeliveryZipcode(string $delivery_zipcode): void
    {
        $this->delivery_zipcode = $delivery_zipcode;
    }

    /**
     * @return string
     */
    public function getDeliveryHousenumber(): string
    {
        return $this->delivery_housenumber;
    }

    /**
     * @param string $delivery_housenumber
     */
    public function setDeliveryHousenumber(string $delivery_housenumber): void
    {
        $this->delivery_housenumber = $delivery_housenumber;
    }

    /**
     * @return array
     */
    public function getDeliveryBagInfo(): array
    {
        return $this->delivery_bag_info;
    }

    /**
     * @param array $delivery_bag_info
     */
    public function setDeliveryBagInfo(array $delivery_bag_info): void
    {
        $this->delivery_bag_info = $delivery_bag_info;
    }

    /**
     * @return Organisation[]|array
     */
    public function getOrganisations(): array
    {
        return $this->organisations;
    }

    /**
     * @param Organisation $organisation
     */
    public function addOrganisation(Organisation $organisation): void
    {
        $this->organisations[] = $organisation;
    }

    /**
     * @return Organisation
     */
    public function getFirstOrganisation(): Organisation
    {
        if (count($this->organisations) == 0) {
            return new Organisation();
        }

        return $this->organisations[0];
    }
}
