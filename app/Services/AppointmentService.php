<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AppointmentService
{
    /** @param array<string, mixed> $data */
    public function create(array $data): Appointment
    {
        return DB::transaction(function () use ($data): Appointment {
            $client = Client::updateOrCreate(
                ['egn' => $data['egn']],
                Arr::only($data, ['first_name', 'last_name', 'phone', 'email']),
            );

            return $client->appointments()->create([
                'appointment_at' => Carbon::createFromFormat('Y-m-d\TH:i', $data['appointment_at'], config('app.display_timezone'))->utc(),
                'description' => $data['description'] ?? null,
                'notification_method' => $data['notification_method'],
            ]);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Appointment $appointment, array $data): void
    {
        DB::transaction(function () use ($data, $appointment): void {
            $client = Client::updateOrCreate(
                ['egn' => $data['egn']],
                Arr::only($data, ['first_name', 'last_name', 'phone', 'email']),
            );

            if (! $appointment->update([
                'client_id' => $client->id,
                'appointment_at' => Carbon::createFromFormat('Y-m-d\TH:i', $data['appointment_at'], config('app.display_timezone'))->utc(),
                'description' => $data['description'] ?? null,
                'notification_method' => $data['notification_method'],
            ])) {
                throw new RuntimeException("Failed to update appointment #{$appointment->id}.");
            }
        });
    }

    public function delete(Appointment $appointment): void
    {
        if (! $appointment->delete()) {
            throw new RuntimeException("Failed to delete appointment #{$appointment->id}.");
        }
    }
}
