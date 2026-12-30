<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => str(fake()->words(3, true)),
            'location' => fake()->city() . ', ' . fake()->country(),
            'capacity' => fake()->numberBetween(1, 100),
            'date' => fake()->date(),
            'time' => fake()->time()
        ];
    }
}
