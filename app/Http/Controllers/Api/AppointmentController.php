<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Services\AppointmentService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller implements HasMiddleware
{
    public function __construct(
        private readonly AppointmentService $appointmentService,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Apply a stricter rate limit to write operations on top of the group's `api` limiter.
     *
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('throttle:api-write', only: ['store', 'update', 'destroy']),
        ];
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $appointments = Appointment::with('client')
            ->fromDate($request->date_from)
            ->toDate($request->date_to)
            ->forEgn($request->egn)
            ->orderByDesc('appointment_at')
            ->paginate($request->integer('per_page', Appointment::PER_PAGE));

        return AppointmentResource::collection($appointments);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        try {
            $appointment = $this->appointmentService->create($request->validated());
            $result = $this->notificationService->send($appointment);
            $appointment->load('client');
        } catch (\Throwable $e) {
            Log::error('API: Failed to create appointment', [
                'egn' => $request->egn,
                'appointment_at' => $request->appointment_at,
                'exception' => $e,
            ]);

            return response()->json(['message' => __('The appointment could not be created. Please try again.')], 500);
        }

        return (new AppointmentResource($appointment))
            ->additional(['message' => $result->message])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Appointment $appointment): AppointmentResource
    {
        $appointment->load('client');

        return new AppointmentResource($appointment);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): AppointmentResource|JsonResponse
    {
        try {
            $this->appointmentService->update($appointment, $request->validated());
            $appointment->load('client');
        } catch (\Throwable $e) {
            Log::error('API: Failed to update appointment', [
                'appointment_id' => $appointment->id,
                'exception' => $e,
            ]);

            return response()->json(['message' => __('The appointment could not be updated. Please try again.')], 500);
        }

        return new AppointmentResource($appointment);
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        try {
            $this->appointmentService->delete($appointment);
        } catch (\Throwable $e) {
            Log::error('API: Failed to delete appointment', [
                'appointment_id' => $appointment->id,
                'exception' => $e,
            ]);

            return response()->json(['message' => __('The appointment could not be deleted. Please try again.')], 500);
        }

        return response()->json(['message' => __('The appointment has been deleted successfully.')]);
    }
}
