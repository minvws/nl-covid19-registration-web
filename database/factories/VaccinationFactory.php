<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'bsn' => $this->faker->sha256,
            'serial' => $this->faker->sha256,
            'location' => $this->faker->sha256,
            'note' => $this->faker->sha256,
            'keyid_client' => $this->faker->sha256,
            'keyid_server' => $this->faker->sha256,
            'user_id' => User::factory(),
        ];
    }
}
