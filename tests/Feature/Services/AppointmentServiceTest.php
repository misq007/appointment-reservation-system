<?php

use App\Enums\NotificationMethod;
use App\Models\Appointment;
use App\Models\Client;
use App\Services\AppointmentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new AppointmentService;
});

function appointmentData(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Ivan',
        'last_name' => 'Petrov',
        'egn' => '1234567890',
        'phone' => '+359888123456',
        'email' => 'ivan@example.com',
        'appointment_at' => '2026-07-15T14:30',
        'description' => 'Initial consultation',
        'notification_method' => 'email',
    ], $overrides);
}

test('create persists an appointment linked to a new client', function () {
    $appointment = $this->service->create(appointmentData());

    expect($appointment)->toBeInstanceOf(Appointment::class)
        ->and(Client::count())->toBe(1)
        ->and(Appointment::count())->toBe(1);

    expect($appointment->client->egn)->toBe('1234567890')
        ->and($appointment->client->first_name)->toBe('Ivan')
        ->and($appointment->client->email)->toBe('ivan@example.com');
});

test('create reuses an existing client matched by egn and refreshes their details', function () {
    $existing = Client::factory()->create([
        'egn' => '1234567890',
        'first_name' => 'Old',
        'email' => 'old@example.com',
    ]);

    $this->service->create(appointmentData([
        'first_name' => 'Updated',
        'email' => 'updated@example.com',
    ]));

    expect(Client::count())->toBe(1);

    $existing->refresh();
    expect($existing->first_name)->toBe('Updated')
        ->and($existing->email)->toBe('updated@example.com')
        ->and($existing->appointments)->toHaveCount(1);
});

test('create converts the local time to UTC and round-trips it back', function () {
    $appointment = $this->service->create(appointmentData(['appointment_at' => '2026-07-15T14:30']));

    // Stored value is UTC. Europe/Sofia is ahead of UTC, so the stored wall-clock is earlier.
    $storedUtc = Carbon::parse($appointment->getRawOriginal('appointment_at'), 'UTC');
    expect($storedUtc->lessThan(Carbon::parse('2026-07-15 14:30', 'UTC')))->toBeTrue();

    // Reading it back through the accessor returns the original local time.
    expect($appointment->fresh()->appointment_at->format('Y-m-d H:i'))->toBe('2026-07-15 14:30');
});

test('create stores the description and notification method', function () {
    $appointment = $this->service->create(appointmentData([
        'notification_method' => 'sms',
    ]));

    expect($appointment->description)->toBe('Initial consultation')
        ->and($appointment->notification_method)->toBe(NotificationMethod::Sms);
});

test('create allows a missing description', function () {
    $data = appointmentData();
    unset($data['description']);

    expect($this->service->create($data)->description)->toBeNull();
});

test('update re-points the appointment to the client matched by egn', function () {
    $appointment = Appointment::factory()->create();
    $originalClientId = $appointment->client_id;

    $this->service->update($appointment, appointmentData(['egn' => '9999999999']));

    $appointment->refresh();
    expect($appointment->client_id)->not->toBe($originalClientId)
        ->and($appointment->client->egn)->toBe('9999999999');
});

test('update changes the appointment fields', function () {
    $appointment = Appointment::factory()->create();

    $this->service->update($appointment, appointmentData([
        'appointment_at' => '2026-08-01T09:15',
        'description' => 'Rescheduled',
        'notification_method' => 'sms',
    ]));

    $appointment->refresh();
    expect($appointment->appointment_at->format('Y-m-d H:i'))->toBe('2026-08-01 09:15')
        ->and($appointment->description)->toBe('Rescheduled')
        ->and($appointment->notification_method)->toBe(NotificationMethod::Sms);
});

test('delete removes the appointment', function () {
    $appointment = Appointment::factory()->create();

    $this->service->delete($appointment);

    expect(Appointment::find($appointment->id))->toBeNull();
});
