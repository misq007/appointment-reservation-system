@extends('layouts.app')

@if (session('appointment_saved'))
@push('scripts')
<script>
    $(function () {
        new bootstrap.Modal($('#appointmentSavedModal')[0]).show();
    });
</script>
@endpush
@endif

@php
$deleteQuestion = __('Are you sure you want to delete the appointment for ":name"?', ['name' => $appointment->name]);

$dateTimeBadge = fn ($value) => '<span class="badge bg-primary fw-normal"><i class="las la-clock me-1"></i>' . e($value?->format('d.m.Y H:i')) . '</span>';

$upcomingColumns = [
    ['attribute' => 'appointment_at',      'title' => __('Date and Time'), 'content' => $dateTimeBadge],
    ['attribute' => 'notification_method', 'title' => __('Notification'),  'content' => fn ($value) => strtoupper($value->value)],
    ['attribute' => 'description',         'title' => __('Description')],
];

$upcomingActions = [[
    'label' => __('View'),
    'icon'  => 'la la-eye',
    'route' => fn ($item) => route('appointments.view', $item->id),
]];
@endphp

@include('modals.delete-confirm')

@section('title', __('Appointment Details'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="las la-calendar"></i> {{ __('Appointment Details') }} &ndash; {{ $appointment->appointment_at->format('d.m.Y H:i') }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline-primary">
            <i class="las la-pencil-alt"></i> {{ __('Edit') }}
        </a>
        <a href="javascript:;"
           class="btn btn-outline-danger confirmationBtn"
           data-question="{{ $deleteQuestion }}"
           data-datetime="{{ $appointment->appointment_at->format('d.m.Y H:i') }}"
           data-action="{{ route('appointments.delete', $appointment) }}">
            <i class="las la-trash"></i> {{ __('Delete') }}
        </a>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="las la-arrow-left"></i> {{ __('Back') }}
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><strong>{{ __('Client Details') }}</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">{{ __('Name') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->client->full_name }}</dd>

                    <dt class="col-sm-4">{{ __('EGN') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->client->egn }}</dd>

                    <dt class="col-sm-4">{{ __('Phone') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->client->phone ?? '—' }}</dd>

                    <dt class="col-sm-4">{{ __('Email') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->client->email ?? '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header"><strong>{{ __('Appointment Info') }}</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">{{ __('Date and Time') }}</dt>
                    <dd class="col-sm-7">
                        <span class="badge bg-primary fw-normal">
                            <i class="las la-clock me-1"></i>{{ $appointment->appointment_at->format('d.m.Y H:i') }}
                        </span>
                    </dd>

                    <dt class="col-sm-5">{{ __('Notification') }}</dt>
                    <dd class="col-sm-7">{{ strtoupper($appointment->notification_method->value) }}</dd>

                    <dt class="col-sm-5">{{ __('Description') }}</dt>
                    <dd class="col-sm-7">{{ $appointment->description ?? '—' }}</dd>

                    <dt class="col-sm-5">{{ __('Booked on') }}</dt>
                    <dd class="col-sm-7">{{ $appointment->created_at->setTimezone('Europe/Sofia')->format('d.m.Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

{{-- Appointment saved modal --}}
@if (session('appointment_saved'))
<div class="modal fade" id="appointmentSavedModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="las la-check-circle"></i> {{ __('Appointment Saved') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">{{ session('appointment_saved') }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Upcoming appointments for the same client --}}
<div class="card">
    <div class="card-header">
        <strong><i class="las la-calendar-alt"></i> {{ __('Upcoming appointments for the same client') }}</strong>
    </div>
    <div class="card-body p-0">
        <x-table :columns="$upcomingColumns" :data="$upcomingAppointments" :actions="$upcomingActions" :actionsDropdown="false" />
    </div>
</div>
@endsection
