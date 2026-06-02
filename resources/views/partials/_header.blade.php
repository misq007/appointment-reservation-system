<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('appointments.index') }}">
            <i class="las la-calendar-check"></i> {{ __('Appointment Booking') }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('appointments.index') ? 'active' : '' }}"
                       href="{{ route('appointments.index') }}">
                        <i class="las la-list"></i> {{ __('All Appointments') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('appointments.create') ? 'active' : '' }}"
                       href="{{ route('appointments.create') }}">
                        <i class="las la-plus-circle"></i> {{ __('New Appointment') }}
                    </a>
                </li>
                <li class="nav-item ms-lg-3 d-flex align-items-center gap-1 py-2 py-lg-0">
                    @foreach(['en' => 'EN', 'bg' => 'БГ'] as $locale => $label)
                        @if(app()->getLocale() === $locale)
                            <span class="badge bg-light text-dark">{{ $label }}</span>
                        @else
                            <a href="{{ route('lang.switch', $locale) }}"
                               class="badge bg-secondary text-white text-decoration-none"
                            >{{ $label }}</a>
                        @endif
                    @endforeach
                </li>
            </ul>
        </div>
    </div>
</nav>
