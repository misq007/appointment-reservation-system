<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'egn' => str_pad((string) fake()->unique()->numberBetween(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
            'phone' => fake()->optional(0.7)->phoneNumber(),
            'email' => fake()->optional(0.8)->safeEmail(),
        ];
    }
}
