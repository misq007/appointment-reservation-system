<?php

namespace App\Http\Requests;

use App\Enums\NotificationMethod;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'egn' => ['required', 'digits:10'],
            'phone' => ['nullable', 'string', 'max:50', 'required_if:notification_method,'.NotificationMethod::Sms->value, 'regex:/^\+?[0-9]{6,15}$/'],
            'email' => ['nullable', 'email', 'max:255', 'required_if:notification_method,'.NotificationMethod::Email->value],
            'appointment_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now'],
            'description' => ['nullable', 'string'],
            'notification_method' => ['required', Rule::enum(NotificationMethod::class)],
        ];
    }

    /**
     * Checks that the requested time slot is not already taken by another appointment.
     * Runs after rules() passes to avoid parsing an invalid date.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->filled('appointment_at') || $validator->errors()->has('appointment_at')) {
                return;
            }

            // Convert the submitted local time to UTC before querying, since the DB stores UTC.
            $utc = Carbon::createFromFormat('Y-m-d\TH:i', $this->appointment_at, config('app.display_timezone'))->utc();

            // Exclude the current appointment so saving without changing the time is allowed.
            $currentAppointmentId = $this->route('appointment')?->id;

            if (Appointment::where('appointment_at', $utc)->where('id', '!=', $currentAppointmentId)->exists()) {
                $validator->errors()->add('appointment_at', __('This time slot is already booked.'));

                return;
            }

            if (Appointment::withinWindow($utc)->where('id', '!=', $currentAppointmentId)->exists()) {
                $validator->errors()->add('appointment_at', __('Appointments must be at least 30 minutes apart.'));
            }
        });
    }

    public function messages(): array
    {
        return [
            'appointment_at.after' => __('The appointment date must be in the future.'),
            'appointment_at.date_format' => __('Invalid date and time format.'),
            'egn.digits' => __('The EGN must contain exactly 10 digits.'),
            'phone.required_if' => __('Phone is required when the notification method is SMS.'),
            'phone.regex' => __('The phone number must contain only digits and may start with +.'),
            'email.required_if' => __('Email is required when the notification method is Email.'),
        ];
    }
}
