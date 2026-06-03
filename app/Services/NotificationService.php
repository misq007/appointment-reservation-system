<?php

namespace App\Services;

use App\DTO\NotificationResult;
use App\Models\Appointment;
use App\Notifications\AppointmentConfirmedNotification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(Appointment $appointment): NotificationResult
    {
        try {
            $appointment->client->notify(new AppointmentConfirmedNotification($appointment));

            return NotificationResult::success($appointment->notification_method->confirmationMessage());
        } catch (\Throwable $e) {
            Log::error('Failed to send notification for appointment', [
                'appointment_id' => $appointment->id,
                'exception' => $e,
            ]);

            return NotificationResult::failure();
        }
    }
}
