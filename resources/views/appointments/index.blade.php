@extends('layouts.app')

@section('title', __('All Appointments'))

@php
    $columns = [
        [
            'attribute' => 'appointment_at',
            'title' => __('Date and Time'),
            'content' => fn ($value) => '
                <span class="badge fw-normal ' . ($value?->isPast() ? 'bg-secondary' : 'bg-primary') . '">
                    <i class="las la-clock me-1"></i>' . e($value?->format('d.m.Y H:i')) . '
                </span>'
        ],
        ['attribute' => 'client',              'title' => __('Client'),       'content' => fn ($value) => $value->full_name],
        ['attribute' => 'client',              'title' => __('EGN'),          'content' => fn ($value) => $value->egn],
        ['attribute' => 'notification_method', 'title' => __('Notification'), 'content' => fn ($value) => strtoupper($value->value)],
    ];

    $tableRowOptions = fn ($item) => $item->appointment_at->isPast()
        ? ['class' => 'row--expired']
        : [];

    $actions = [
        'view',
        'edit',
        fn ($item) => [
            'label'      => __('Delete'),
            'icon'       => 'la la-trash',
            'route'      => 'javascript:;',
            'attributes' => [
                'class'         => 'text-danger confirmationBtn',
                'data-question' => __('Are you sure you want to delete the appointment for ":name"?', ['name' => $item->name]),
                'data-datetime' => $item->appointment_at->format('d.m.Y H:i'),
                'data-action'   => route('appointments.delete', $item->id),
            ],
        ],
    ];
@endphp

@include('modals.delete-confirm')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="las la-list"></i> {{ __('All Appointments') }}</h4>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            <i class="las la-plus"></i> {{ __('New Appointment') }}
        </a>
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('appointments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">{{ __('From date') }}</label>
                    <input type="text" name="date_from" class="form-control datetime-picker"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('To date') }}</label>
                    <input type="text" name="date_to" class="form-control datetime-picker"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('EGN') }}</label>
                    <input type="text" name="egn" class="form-control" maxlength="10" value="{{ request('egn') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="las la-search"></i> {{ __('Filter') }}
                    </button>
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
                        <i class="las la-times"></i> {{ __('Clear') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card">
        <div class="card-body p-0">
            <x-table :columns="$columns" :data="$appointments" :actions="$actions" :tableRowOptions="$tableRowOptions"/>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $appointments->withQueryString()->links() }}
    </div>
    @push('style')
        <style>
            .row--expired td {
                background-color: #f1f1f1;
                color: #6c757d !important;
            }
        </style>
    @endpush

@endsection
