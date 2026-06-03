<?php

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// A base future time shared across tests, anchored so it always passes `after:now`.
function baseTime(): Carbon
{
    return Carbon::now('Europe/Sofia')->addDay()->setTime(10, 0)->seconds(0);
}

function validPayload(string $appointmentAt): array
{
    return [
        'first_name'          => 'Test',
        'last_name'           => 'User',
        'egn'                 => '1234567890',
        'email'               => 'test@example.com',
        'appointment_at'      => $appointmentAt,
        'notification_method' => 'email',
    ];
}

test('booking exactly 30 minutes after an existing appointment is allowed', function () {
    Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->postJson(route('api.v1.appointments.store'), validPayload(
        baseTime()->addMinutes(30)->format('Y-m-d\TH:i')
    ))->assertStatus(201);
});

test('booking exactly 30 minutes before an existing appointment is allowed', function () {
    Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->postJson(route('api.v1.appointments.store'), validPayload(
        baseTime()->subMinutes(30)->format('Y-m-d\TH:i')
    ))->assertStatus(201);
});

test('booking less than 30 minutes after an existing appointment is rejected', function () {
    Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->postJson(route('api.v1.appointments.store'), validPayload(
        baseTime()->addMinutes(29)->format('Y-m-d\TH:i')
    ))->assertUnprocessable()
        ->assertJsonPath('errors.appointment_at.0', 'Appointments must be at least 30 minutes apart.');
});

test('booking less than 30 minutes before an existing appointment is rejected', function () {
    Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->postJson(route('api.v1.appointments.store'), validPayload(
        baseTime()->subMinutes(29)->format('Y-m-d\TH:i')
    ))->assertUnprocessable()
        ->assertJsonPath('errors.appointment_at.0', 'Appointments must be at least 30 minutes apart.');
});

test('booking the exact same time slot is rejected with a specific message', function () {
    Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->postJson(route('api.v1.appointments.store'), validPayload(
        baseTime()->format('Y-m-d\TH:i')
    ))->assertUnprocessable()
        ->assertJsonPath('errors.appointment_at.0', 'This time slot is already booked.');
});

test('updating an appointment to its own time is allowed', function () {
    $appointment = Appointment::factory()->create(['appointment_at' => baseTime()->utc()]);

    $this->putJson(route('api.v1.appointments.update', $appointment), validPayload(
        baseTime()->format('Y-m-d\TH:i')
    ))->assertOk();
});
