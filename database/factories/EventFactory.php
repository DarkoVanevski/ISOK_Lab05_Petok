<?php

namespace Database\Factories;

use App\Enums\EventType;
use App\Models\Organiser;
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
        $types = EventType::values();

        return [
            //
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(2),
            'type' => $this->faker->randomElement($types),
            'organiser_id' => Organiser::inRandomOrder()->first()?->id ?? Organiser::factory(),
            'date' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
        ];
    }
}
