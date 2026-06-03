<?php

namespace Database\Factories;

use App\Enums\NotificationMethod;
use App\Models\Appointment;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'appointment_at' => fake()->unique()->dateTimeBetween('now', '+3 months'),
            'description' => fake()->optional(0.6)->sentence(),
            'notification_method' => fake()->randomElement(NotificationMethod::values()),
        ];
    }
}
