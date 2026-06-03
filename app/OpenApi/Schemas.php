<?php

namespace App\OpenApi;

use App\Enums\NotificationMethod;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'AppointmentRequest',
    required: ['first_name', 'last_name', 'egn', 'appointment_at', 'notification_method'],
    properties: [
        new OA\Property(property: 'first_name', type: 'string', maxLength: 100, example: 'John'),
        new OA\Property(property: 'last_name', type: 'string', maxLength: 100, example: 'Doe'),
        new OA\Property(property: 'egn', description: '10-digit national identifier', type: 'string', pattern: '^\d{10}$', example: '1234567890'),
        new OA\Property(property: 'phone', description: 'Optional leading + followed by 6–15 digits', type: 'string', maxLength: 50, pattern: '^\+?[0-9]{6,15}$', nullable: true, example: '+359888123456'),
        new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, nullable: true, example: 'john.doe@example.com'),
        new OA\Property(property: 'appointment_at', description: 'Local date-time (format: Y-m-dTH:i). Must be in the future.', type: 'string', example: '2026-07-15T10:00'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Regular checkup'),
        new OA\Property(property: 'notification_method', type: 'string', enum: NotificationMethod::class, example: 'email'),
    ],
)]
#[OA\Schema(
    schema: 'Client',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'first_name', type: 'string', example: 'John'),
        new OA\Property(property: 'last_name', type: 'string', example: 'Doe'),
        new OA\Property(property: 'full_name', type: 'string', example: 'John Doe'),
        new OA\Property(property: 'egn', type: 'string', example: '1234567890'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+359888123456'),
        new OA\Property(property: 'email', type: 'string', nullable: true, example: 'john.doe@example.com'),
    ],
)]
#[OA\Schema(
    schema: 'Appointment',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'appointment_at', type: 'string', format: 'date-time', example: '2026-07-15T10:00:00+03:00'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Regular checkup'),
        new OA\Property(property: 'notification_method', type: 'string', enum: NotificationMethod::class, example: 'email'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-06-01T12:00:00+00:00'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-06-01T12:00:00+00:00'),
        new OA\Property(property: 'client', ref: '#/components/schemas/Client'),
    ],
)]
#[OA\Schema(
    schema: 'AppointmentResponse',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Appointment'),
    ],
)]
#[OA\Schema(
    schema: 'AppointmentCreatedResponse',
    properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Appointment'),
        new OA\Property(property: 'message', type: 'string', example: 'Appointment saved successfully! The client will be notified via Email.'),
    ],
)]
#[OA\Schema(
    schema: 'PaginatedAppointments',
    properties: [
        new OA\Property(
            property: 'data',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/Appointment'),
        ),
        new OA\Property(
            property: 'links',
            type: 'object',
            properties: [
                new OA\Property(property: 'first', type: 'string', nullable: true, example: 'http://example.com/api/v1/appointments?page=1'),
                new OA\Property(property: 'last', type: 'string', nullable: true, example: 'http://example.com/api/v1/appointments?page=3'),
                new OA\Property(property: 'prev', type: 'string', nullable: true, example: null),
                new OA\Property(property: 'next', type: 'string', nullable: true, example: 'http://example.com/api/v1/appointments?page=2'),
            ],
        ),
        new OA\Property(
            property: 'meta',
            type: 'object',
            properties: [
                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                new OA\Property(property: 'from', type: 'integer', nullable: true, example: 1),
                new OA\Property(property: 'last_page', type: 'integer', example: 3),
                new OA\Property(property: 'per_page', type: 'integer', example: 15),
                new OA\Property(property: 'to', type: 'integer', nullable: true, example: 15),
                new OA\Property(property: 'total', type: 'integer', example: 42),
                new OA\Property(property: 'path', type: 'string', example: 'http://example.com/api/v1/appointments'),
            ],
        ),
    ],
)]
#[OA\Schema(
    schema: 'ValidationError',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The first name field is required.'),
        new OA\Property(property: 'errors', type: 'object', example: ['first_name' => ['The first name field is required.']]),
    ],
)]
#[OA\Schema(
    schema: 'MessageResponse',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'The appointment has been deleted successfully.'),
    ],
)]
class Schemas {}
