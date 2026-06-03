<?php

namespace App\Enums;

enum NotificationMethod: string
{
    case Sms = 'sms';
    case Email = 'email';

    /**
     * The backing values, for validation rules, factories and API schemas.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Human-facing message confirming how the client will be notified.
     */
    public function confirmationMessage(): string
    {
        return match ($this) {
            self::Sms => __('The client will be notified via SMS.'),
            self::Email => __('The client will be notified via Email.'),
        };
    }
}
