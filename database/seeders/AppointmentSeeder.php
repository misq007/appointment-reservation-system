<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Client;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::factory(10)->create();

        $clients->each(function (Client $client) {
            Appointment::factory(fake()->numberBetween(1, 4))->create([
                'client_id' => $client->id,
            ]);
        });
    }
}
