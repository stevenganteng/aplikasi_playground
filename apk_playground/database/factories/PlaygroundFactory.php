<?php

namespace Database\Factories;

use App\Models\Playground;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Playground>
 */
class PlaygroundFactory extends Factory
{
    protected $model = Playground::class;

    public function definition(): array
    {
        return [
            'owner_id' => User::factory(),
            'name' => $this->faker->company.' Playground',
            'description' => $this->faker->sentence(10),
            'address' => $this->faker->address,
            'latitude' => $this->faker->latitude(-8, 6),
            'longitude' => $this->faker->longitude(95, 141),
            'price_per_hour' => $this->faker->numberBetween(50000, 250000),
            'open_time' => '08:00',
            'close_time' => '20:00',
            'is_featured' => $this->faker->boolean(20),
            'type' => $this->faker->randomElement(['Indoor', 'Outdoor', 'Toddler']),
        ];
    }
}

