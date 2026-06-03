@extends('layouts.app')

@section('title', __('New Appointment'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="las la-plus-circle"></i> {{ __('Add New Appointment') }}</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('appointments.store') }}">
                        @csrf

                        <h6 class="text-muted mb-3">{{ __('Client Details') }}</h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('First Name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name') }}" maxlength="100">
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('Last Name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name') }}" maxlength="100">
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ __('EGN') }} <span class="text-danger">*</span></label>
                                <input type="text" name="egn" class="form-control @error('egn') is-invalid @enderror"
                                       value="{{ old('egn') }}" maxlength="10">
                                @error('egn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('Phone') }}</label>
                                <input type="text" name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" maxlength="50">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">{{ __('Email') }}</label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>
                        <h6 class="text-muted mb-3">{{ __('Appointment Info') }}</h6>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="las la-clock"></i> {{ __('Date and Time') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="appointment_at"
                                       class="form-control @error('appointment_at') is-invalid @enderror datetime-picker"
                                       value="{{ old('appointment_at') }}"
                                       data-min-date="{{ now()->format('Y-m-d\TH:i') }}">
                                @error('appointment_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('Notification Method') }} <span class="text-danger">*</span>
                                </label>
                                <select name="notification_method" class="form-select @error('notification_method') is-invalid @enderror">
                                    <option value="">{{ __('— select —') }}</option>
                                    @foreach($notificationMethods as $method)
                                        <option value="{{ $method }}" {{ old('notification_method') === $method ? 'selected' : '' }}>
                                            {{ strtoupper($method) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('notification_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Description') }}</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="las la-save"></i> {{ __('Save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
