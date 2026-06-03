<?php

namespace App\DTO;

use InvalidArgumentException;

final readonly class NotificationResult
{
    public function __construct(
        public bool $success,
        public string $message,
    ) {
        if (trim($message) === '') {
            throw new InvalidArgumentException('NotificationResult message cannot be empty.');
        }
    }

    public static function success(string $message): self
    {
        return new self(success: true, message: $message);
    }

    public static function failure(?string $message = null): self
    {
        return new self(success: false, message: $message ?? __('The notification could not be sent.'));
    }
}
