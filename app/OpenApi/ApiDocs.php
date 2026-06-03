<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/**
 * Holds the OpenAPI document metadata and endpoint operations for the API.
 *
 * The methods are documentation anchors only — they are never executed; swagger-php
 * reads their attributes when generating the spec. The actual logic lives in
 * {@see \App\Http\Controllers\Api\AppointmentController}.
 */
#[OA\Info(
    title: 'Appointment Reservation System API',
    version: '1.0.0',
    description: 'REST API for managing appointments. Response date-times are ISO 8601 with timezone offset. Input `appointment_at` must be local time in `Y-m-dTH:i` format.',
)]
#[OA\Server(url: L5_SWAGGER_CONST_HOST, description: 'App server')]
class ApiDocs
{
    #[OA\Get(
        path: '/api/v1/appointments',
        operationId: 'listAppointments',
        summary: 'List appointments',
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 15, minimum: 1, maximum: 100)),
            new OA\Parameter(name: 'date_from', in: 'query', required: false, description: 'Filter from local date-time (Y-m-dTH:i)', schema: new OA\Schema(type: 'string', example: '2026-06-01T08:00')),
            new OA\Parameter(name: 'date_to', in: 'query', required: false, description: 'Filter to local date-time (Y-m-dTH:i)', schema: new OA\Schema(type: 'string', example: '2026-06-30T23:59')),
            new OA\Parameter(name: 'egn', in: 'query', required: false, description: 'Filter by client EGN (10-digit national ID)', schema: new OA\Schema(type: 'string', example: '1234567890')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Paginated list of appointments',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedAppointments'),
            ),
        ],
    )]
    public function index(): void {}

    #[OA\Post(
        path: '/api/v1/appointments',
        operationId: 'createAppointment',
        summary: 'Create an appointment',
        tags: ['Appointments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AppointmentRequest'),
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Appointment created',
                content: new OA\JsonContent(ref: '#/components/schemas/AppointmentCreatedResponse'),
            ),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function store(): void {}

    #[OA\Get(
        path: '/api/v1/appointments/{id}',
        operationId: 'getAppointment',
        summary: 'Get an appointment',
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment details',
                content: new OA\JsonContent(ref: '#/components/schemas/AppointmentResponse'),
            ),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function show(): void {}

    #[OA\Put(
        path: '/api/v1/appointments/{id}',
        operationId: 'updateAppointment',
        summary: 'Update an appointment',
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AppointmentRequest'),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Appointment updated',
                content: new OA\JsonContent(ref: '#/components/schemas/AppointmentResponse'),
            ),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function update(): void {}

    #[OA\Delete(
        path: '/api/v1/appointments/{id}',
        operationId: 'deleteAppointment',
        summary: 'Delete an appointment',
        tags: ['Appointments'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Appointment deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 404, description: 'Not found', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 500, description: 'Server error', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function destroy(): void {}
}
