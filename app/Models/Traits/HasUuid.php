<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Ramsey\Uuid\Uuid;

/**
 * Trait HasUuid
 * @package App\Models\Traits
 * @author Pauline Vos <info@pauline-vos.nl>
 */
trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::saving(function ($model) {
            foreach ($model->getUuidFields() as $uuidField) {
                if (empty($model->{$uuidField})) {
                    $model->{$uuidField} = Uuid::uuid4()->toString();
                }
            }
        });
    }

    /**
     * Overwite this function to add additional Uuid fields. Defaults to Primary key
     *
     * @return array|string[]
     */
    public function getUuidFields()
    {
        return [$this->getKeyName()];
    }

    /**
     * When Primary key is an Uuid then set Primary key incrementing to false
     *
     * @return bool
     */
    public function getIncrementing()
    {
        return !in_array($this->getKeyName(), $this->getUuidFields());
    }

    /**
     * When Primary key is an Uuid then set Primary key type to string
     *
     * @return string
     */
    public function getKeyType()
    {
        return in_array($this->getKeyName(), $this->getUuidFields()) ? 'string' : 'int';
    }
}
