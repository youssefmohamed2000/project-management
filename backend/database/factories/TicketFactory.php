<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'rank' => rand(0, 5), // Default status
            'board_id' => null, // This will be set when creating the ticket in relation to a board
            'creator_id' => null, // This will be set when creating the ticket in relation to a user
        ];
    }
}
