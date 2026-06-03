<?php

namespace App\Notifications;

use App\Enums\NotificationMethod;
use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\VonageMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class AppointmentConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    private const DATE_FORMAT = 'd.m.Y H:i';

    /**
     * Total number of attempts before the queued notification is marked failed.
     */
    public int $tries = 3;

    public function __construct(public readonly Appointment $appointment) {}

    /**
     * Selects the delivery channel based on the appointment's notification_method.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return match ($this->appointment->notification_method) {
            NotificationMethod::Sms => $this->smsChannels(),
            NotificationMethod::Email => ['mail'],
        };
    }

    /**
     * Only dispatch via Vonage when SMS credentials are configured. In local or
     * unconfigured environments this returns no channels, so the notification is
     * skipped silently instead of throwing while contacting the SMS provider.
     *
     * @return array<int, string>
     */
    private function smsChannels(): array
    {
        $configured = config('vonage.api_key')
            && config('vonage.api_secret')
            && config('vonage.sms_from');

        return $configured ? ['vonage'] : [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Appointment Confirmed'))
            ->greeting(__('Hello, :name!', ['name' => $notifiable->full_name]))
            ->line($this->confirmationLine())
            ->line(__('Thank you!'));
    }

    public function toVonage(object $notifiable): VonageMessage
    {
        return (new VonageMessage)->content($this->confirmationLine());
    }

    /**
     * Seconds to wait before each retry, growing with successive attempts.
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    /**
     * Handles a queued notification that has exhausted all retry attempts.
     */
    public function failed(\Throwable $e): void
    {
        Log::error('Appointment confirmation notification failed permanently', [
            'appointment_id' => $this->appointment->id,
            'notification_method' => $this->appointment->notification_method->value,
            'exception' => $e,
        ]);
    }

    private function confirmationLine(): string
    {
        return __('Your appointment has been confirmed for :date.', [
            'date' => $this->appointment->appointment_at->format(self::DATE_FORMAT),
        ]);
    }
}
