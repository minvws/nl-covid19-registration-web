<?php

namespace Database\Factories;

use App\Models\Vaccination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @phpstan-extends Factory<\App\Models\Vaccination>
 */
class VaccinationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Vaccination::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'registration' => $this->faker->sha256,
            'keyid_client' => $this->faker->sha256,
            'keyid_server' => $this->faker->sha256,
        ];
    }
}
