<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Services\AppointmentService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(
        private readonly AppointmentService $appointmentService,
        private readonly NotificationService $notificationService,
    ) {}

    public function index(): View
    {
        $appointments = Appointment::with('client')
            ->fromDate(request('date_from'))
            ->toDate(request('date_to'))
            ->forEgn(request('egn'))
            ->orderByDesc('appointment_at')
            ->paginate(Appointment::PER_PAGE);

        return view('appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $notificationMethods = $this->notificationService->availableMethods();

        return view('appointments.create', compact('notificationMethods'));
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        try {
            $appointment = $this->appointmentService->create($request->validated());
            $result = $this->notificationService->send($appointment);
        } catch (\Throwable $e) {
            Log::error('Failed to create appointment', [
                'egn' => $request->egn,
                'appointment_at' => $request->appointment_at,
                'exception' => $e,
            ]);

            return redirect()->back()->withInput()
                ->with('error', __('The appointment could not be created. Please try again.'));
        }

        return redirect()->route('appointments.view', $appointment)
            ->with('appointment_saved', $result->message);
    }

    public function view(Appointment $appointment): View
    {
        $appointment->load('client');

        $upcomingAppointments = $appointment->client->appointments()
            ->where('id', '!=', $appointment->id)
            ->where('appointment_at', '>', now())
            ->orderBy('appointment_at')
            ->get();

        return view('appointments.show', compact('appointment', 'upcomingAppointments'));
    }

    public function edit(Appointment $appointment): View
    {
        $appointment->load('client');

        $notificationMethods = $this->notificationService->availableMethods();

        return view('appointments.edit', compact('appointment', 'notificationMethods'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        try {
            $this->appointmentService->update($appointment, $request->validated());
        } catch (\Throwable $e) {
            Log::error('Failed to update appointment', [
                'appointment_id' => $appointment->id,
                'exception' => $e,
            ]);

            return redirect()->back()->withInput()
                ->with('error', __('The appointment could not be updated. Please try again.'));
        }

        return redirect()->route('appointments.view', $appointment)
            ->with('success', __('The appointment has been updated successfully.'));
    }

    public function delete(Appointment $appointment): RedirectResponse
    {
        try {
            $this->appointmentService->delete($appointment);
        } catch (\Throwable $e) {
            Log::error('Failed to delete appointment', [
                'appointment_id' => $appointment->id,
                'exception' => $e,
            ]);

            return redirect()->route('appointments.index')
                ->with('error', __('The appointment could not be deleted. Please try again.'));
        }

        return redirect()->route('appointments.index')
            ->with('success', __('The appointment has been deleted successfully.'));
    }
}
