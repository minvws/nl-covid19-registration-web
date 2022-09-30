<?php

declare(strict_types=1);

namespace App\Dto;

use Carbon\Carbon;

class Organisation
{
    protected string $practice_name;
    protected string $practice_phone;
    protected string $company;
    protected string $category;
    protected string $commerce_number;
    protected string $zipcode;
    protected string $house_number;
    protected string $expected_vaccinations;
    protected Carbon $created_at;
    protected array $kvk_info = [];
    protected array $bag_info = [];
    protected string $signatory_name;
    protected string $signatory_email;
    protected string $signatory_phone;

    /** @var Contact[] */
    protected array $contacts = [];

    /**
     * @return string
     */
    public function getPracticeName(): string
    {
        return $this->practice_name;
    }

    /**
     * @param string $practice_name
     */
    public function setPracticeName(string $practice_name): void
    {
        $this->practice_name = $practice_name;
    }

    /**
     * @return string
     */
    public function getPracticePhone(): string
    {
        return $this->practice_phone;
    }

    /**
     * @param string $practice_phone
     */
    public function setPracticePhone(string $practice_phone): void
    {
        $this->practice_phone = $practice_phone;
    }

    /**
     * @return string
     */
    public function getCompany(): string
    {
        return $this->company;
    }

    /**
     * @param string $company
     */
    public function setCompany(string $company): void
    {
        $this->company = $company;
    }

    /**
     * @return string
     */
    public function getCommerceNumber(): string
    {
        return $this->commerce_number;
    }

    /**
     * @param string $commerce_number
     */
    public function setCommerceNumber(string $commerce_number): void
    {
        $this->commerce_number = $commerce_number;
    }

    /**
     * @return string
     */
    public function getZipcode(): string
    {
        return $this->zipcode;
    }

    /**
     * @param string $zipcode
     */
    public function setZipcode(string $zipcode): void
    {
        $this->zipcode = $zipcode;
    }

    /**
     * @return string
     */
    public function getHouseNumber(): string
    {
        return $this->house_number;
    }

    /**
     * @param string $house_number
     */
    public function setHouseNumber(string $house_number): void
    {
        $this->house_number = $house_number;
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
     * @return array
     */
    public function getKvkInfo(): array
    {
        return $this->kvk_info;
    }

    /**
     * @param array $kvk_info
     */
    public function setKvkInfo(array $kvk_info): void
    {
        $this->kvk_info = $kvk_info;
    }

    /**
     * @return array
     */
    public function getBagInfo(): array
    {
        return $this->bag_info;
    }

    /**
     * @param array $bag_info
     */
    public function setBagInfo(array $bag_info): void
    {
        $this->bag_info = $bag_info;
    }

    public function getKvkBusinessName(): string
    {
        return $this->kvk_info['handelsnaam'] ?? "";
    }

    public function getBagDescription(): string
    {
        return $this->bag_info['omschrijving'] ?? "";
    }

    /**
     * @return string
     */
    public function getSignatoryName(): string
    {
        return $this->signatory_name;
    }

    /**
     * @param string $signatory_name
     */
    public function setSignatoryName(string $signatory_name): void
    {
        $this->signatory_name = $signatory_name;
    }

    /**
     * @return string
     */
    public function getSignatoryEmail(): string
    {
        return $this->signatory_email;
    }

    /**
     * @param string $signatory_email
     */
    public function setSignatoryEmail(string $signatory_email): void
    {
        $this->signatory_email = $signatory_email;
    }

    /**
     * @return string
     */
    public function getSignatoryPhone(): string
    {
        return $this->signatory_phone;
    }

    /**
     * @param string $signatory_phone
     */
    public function setSignatoryPhone(string $signatory_phone): void
    {
        $this->signatory_phone = $signatory_phone;
    }

    /**
     * @return Contact[]|array
     */
    public function getContacts(): array
    {
        return $this->contacts;
    }

    /**
     * @param Contact $contact
     */
    public function addContact(Contact $contact): void
    {
        $this->contacts[] = $contact;
    }

    /**
     * @return string
     */
    public function getCategory(): string
    {
        return $this->category;
    }

    /**
     * @param string $category
     */
    public function setCategory(string $category): void
    {
        $this->category = $category;
    }
}
