<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appointment_at' => $this->appointment_at->setTimezone(config('app.display_timezone'))->toIso8601String(),
            'description' => $this->description,
            'notification_method' => $this->notification_method->value,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'client' => [
                'id' => $this->client->id,
                'first_name' => $this->client->first_name,
                'last_name' => $this->client->last_name,
                'full_name' => $this->client->full_name,
                'egn' => $this->client->egn,
                'phone' => $this->client->phone,
                'email' => $this->client->email,
            ],
        ];
    }
}
