<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | Lienzo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body class="admin-body">
    @php
        $appointmentCards = $todayAppointments->merge($upcomingAppointments)->unique('id')->sortBy('scheduled_at');
    @endphp

    <!-- Navbar Horizontal Superior -->
    <nav class="admin-navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <div class="navbar-brand__icon">L</div>
                <div class="navbar-brand__text">
                    <h1>BarberPro</h1>
                    <span>Panel de administración</span>
                </div>
            </div>

            <div class="navbar-menu">
                <a href="#dashboard" class="navbar-link active" data-section="dashboard">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#citas" class="navbar-link" data-section="citas">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Citas</span>
                </a>
                <a href="#clientes" class="navbar-link" data-section="clientes">
                    <i class="fa-solid fa-users"></i>
                    <span>Clientes</span>
                </a>
                <a href="#servicios" class="navbar-link" data-section="servicios">
                    <i class="fa-solid fa-scissors"></i>
                    <span>Servicios</span>
                </a>
                <a href="#barberos" class="navbar-link" data-section="barberos">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>Barberos</span>
                </a>
            </div>

            <div class="navbar-actions">
                @php
                    $notificationCount = $adminNotifications->count();
                @endphp
                <div class="navbar-notifications">
                    <button class="navbar-icon-btn" id="notification-toggle" type="button" title="Notificaciones" aria-expanded="false" aria-controls="notification-panel">
                        <i class="fa-solid fa-bell"></i>
                        @if ($notificationCount > 0)
                            <span class="notification-badge">{{ $notificationCount }}</span>
                        @endif
                    </button>
                    <div class="notification-panel" id="notification-panel" hidden>
                        <div class="notification-panel__header">
                            <strong>Notificaciones</strong>
                            @if ($notificationCount > 0)
                                <span class="notification-badge is-inline">{{ $notificationCount }} nuevas</span>
                            @endif
                        </div>
                        <div class="notification-panel__body">
                            @forelse ($adminNotifications as $notification)
                                <div class="notification-item">
                                    <div class="notification-item__icon">
                                        <i class="fa-solid fa-bell"></i>
                                    </div>
                                    <div class="notification-item__content">
                                        <p>{{ $notification->message }}</p>
                                        <span>{{ $notification->created_at?->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="notification-empty">
                                    <i class="fa-regular fa-bell"></i>
                                    <p>Sin notificaciones nuevas.</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="notification-panel__footer">
                            <a href="#citas" class="notification-link" data-section="citas">Ver todas las citas</a>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="navbar-logout">
                    @csrf
                    <button type="submit" class="navbar-icon-btn" title="Cerrar sesión">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="admin-content">
        <div class="content-wrapper">
            @if (session('status'))
                <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert admin-alert--error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Sección Dashboard -->
            <section id="dashboard" class="content-section active">
                <header class="section-header">
                    <div>
                        <h2>Dashboard</h2>
                        <p>Vista general de operación</p>
                    </div>
                </header>

                <div class="admin-kpi-grid">
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--primary">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Citas hoy</p>
                            <strong>{{ $stats['appointments_today'] }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--info">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Próximas 24 h</p>
                            <strong>{{ $stats['appointments_tomorrow'] }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--success">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Ingresos hoy</p>
                            <strong>${{ number_format($stats['income_today'], 2) }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--warning">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Pendientes</p>
                            <strong>{{ $stats['pending_total'] }}</strong>
                        </div>
                    </article>
                </div>

                <div class="dashboard-info-panel">
                    <div class="info-card">
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <h4>Horario de hoy</h4>
                            <p>9:00 AM - 8:00 PM</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <i class="fa-solid fa-calendar-week"></i>
                        <div>
                            <h4>Citas esta semana</h4>
                            <p>{{ $stats['appointments_today'] + $stats['appointments_tomorrow'] }} reservadas</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <i class="fa-solid fa-users"></i>
                        <div>
                            <h4>Total clientes</h4>
                            <p>{{ $stats['clients_total'] }} registrados</p>
                        </div>
                    </div>
                </div>

                <!-- Citas Recién Confirmadas -->
                @if($recentlyConfirmed->count() > 0)
                <div class="recently-confirmed-section">
                    <div class="section-title-bar">
                        <h3><i class="fa-solid fa-bell"></i> Citas Recién Confirmadas</h3>
                        <span class="badge-count">{{ $recentlyConfirmed->count() }} nuevas</span>
                    </div>
                    
                    <div class="recently-confirmed-grid">
                        @foreach($recentlyConfirmed as $appointment)
                            @php
                                $scheduledAt = $appointment->scheduled_at;
                                $confirmedAt = $appointment->confirmed_at;
                            @endphp
                            <article class="recently-confirmed-card">
                                <div class="recently-confirmed-badge">
                                    <i class="fa-solid fa-check-circle"></i> CONFIRMADA
                                </div>
                                
                                <div class="recently-confirmed-header">
                                    <h4>{{ $appointment->user->name ?? 'Cliente sin cuenta' }}</h4>
                                    <span class="confirmed-time">
                                        <i class="fa-solid fa-check"></i> Confirmada hace {{ $confirmedAt->diffForHumans() }}
                                    </span>
                                </div>
                                
                                <div class="recently-confirmed-details">
                                    <div class="detail-item">
                                        <i class="fa-solid fa-calendar"></i>
                                        <span>{{ $scheduledAt->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fa-solid fa-clock"></i>
                                        <span>{{ $scheduledAt->format('H:i') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fa-solid fa-scissors"></i>
                                        <span>{{ $appointment->services->pluck('name')->join(', ') ?: 'Corte básico' }}</span>
                                    </div>
                                </div>
                                
                                <div class="recently-confirmed-id">ID: SJT{{ $appointment->id }}</div>
                            </article>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Próximas Citas Importantes -->
                @php
                    $importantAppointments = $appointmentCards
                        ->filter(function($appt) {
                            $scheduledAt = $appt->scheduled_at;
                            return $appt->status === 'confirmed' &&
                                   $scheduledAt &&
                                   ($scheduledAt->isToday() || $scheduledAt->isTomorrow());
                        })
                        ->take(3);
                @endphp

                @if($importantAppointments->count() > 0)
                <div class="important-appointments-section">
                    <div class="section-title-bar">
                        <h3><i class="fa-solid fa-star"></i> Próximas Citas Importantes</h3>
                        <a href="#citas" class="link-view-all" data-section="citas">Ver todas <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    
                    <div class="important-appointments-grid">
                        @foreach($importantAppointments as $appointment)
                            @php
                                $scheduledAt = $appointment->scheduled_at;
                                $isToday = $scheduledAt->isToday();
                            @endphp
                            <article class="important-appt-card {{ $isToday ? 'is-today' : '' }}">
                                <div class="important-appt-badge">
                                    @if($isToday)
                                        <i class="fa-solid fa-circle-exclamation"></i> HOY
                                    @else
                                        <i class="fa-solid fa-calendar-day"></i> MAÑANA
                                    @endif
                                </div>
                                
                                <div class="important-appt-header">
                                    <h4>{{ $appointment->user->name ?? 'Cliente sin cuenta' }}</h4>
                                    <span class="important-appt-time">
                                        <i class="fa-solid fa-clock"></i> {{ $scheduledAt->format('H:i') }}
                                    </span>
                                </div>
                                
                                <div class="important-appt-details">
                                    <div class="detail-item">
                                        <i class="fa-solid fa-scissors"></i>
                                        <span>{{ $appointment->services->pluck('name')->join(', ') ?: 'Corte básico' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fa-solid fa-user-tie"></i>
                                        <span>{{ $appointment->barber->name ?? 'Sin asignar' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fa-solid fa-dollar-sign"></i>
                                        <span>${{ number_format((float) $appointment->total_amount, 2) }}</span>
                                    </div>
                                </div>
                                
                                <div class="important-appt-id">ID: SJT{{ $appointment->id }}</div>
                            </article>
                        @endforeach
                    </div>
                </div>
                @endif
            </section>

            <!-- Sección Citas -->
            <section id="citas" class="content-section">
                <header class="section-header">
                    <div>
                        <h2>Citas</h2>
                        <p>Gestiona todas las reservas de tu barbería</p>
                    </div>
                    <a class="section-btn" href="{{ route('appointments.create') }}">
                        <i class="fa-solid fa-plus"></i> Nueva cita
                    </a>
                </header>

                <article class="admin-panel filters-panel">
                    <div class="filters-section">
                        <h4 class="filter-label">Estado</h4>
                        <div class="filters-wrap">
                            <button type="button" class="chip-btn is-on" data-status-filter="all">
                                <i class="fa-solid fa-list"></i> Todas
                            </button>
                            <button type="button" class="chip-btn" data-status-filter="confirmed">
                                <i class="fa-solid fa-circle-check"></i> Confirmadas
                            </button>
                            <button type="button" class="chip-btn" data-status-filter="pending">
                                <i class="fa-solid fa-clock"></i> Pendientes
                            </button>
                            <button type="button" class="chip-btn" data-status-filter="cancelled">
                                <i class="fa-solid fa-circle-xmark"></i> Canceladas
                            </button>
                        </div>
                    </div>
                    
                    <div class="filters-divider"></div>
                    
                    <div class="filters-section">
                        <h4 class="filter-label">Período</h4>
                        <div class="filters-wrap">
                            <button type="button" class="chip-btn is-on" data-day-filter="all">
                                <i class="fa-solid fa-calendar"></i> Todas
                            </button>
                            <button type="button" class="chip-btn" data-day-filter="today">
                                <i class="fa-solid fa-calendar-day"></i> Hoy <span class="badge">{{ $stats['appointments_today'] }}</span>
                            </button>
                            <button type="button" class="chip-btn" data-day-filter="tomorrow">
                                <i class="fa-solid fa-calendar-plus"></i> Mañana <span class="badge">{{ $stats['appointments_tomorrow'] }}</span>
                            </button>
                            <button type="button" class="chip-btn" data-day-filter="upcoming">
                                <i class="fa-solid fa-calendar-days"></i> Próximas
                            </button>
                        </div>
                    </div>
                </article>

                <div class="appointments-list-organized">
                    @php
                        $appointmentsToday = $appointmentCards->filter(function($appt) { return $appt->scheduled_at && $appt->scheduled_at->isToday(); })->sortBy('scheduled_at');
                        $appointmentsTomorrow = $appointmentCards->filter(function($appt) { return $appt->scheduled_at && $appt->scheduled_at->isTomorrow(); })->sortBy('scheduled_at');
                        $appointmentsUpcoming = $appointmentCards->filter(function($appt) { return $appt->scheduled_at && $appt->scheduled_at->isFuture() && !$appt->scheduled_at->isTomorrow(); })->sortBy('scheduled_at');
                        $appointmentsPast = $appointmentCards->filter(function($appt) { return $appt->scheduled_at && $appt->scheduled_at->isPast() && !$appt->scheduled_at->isToday(); })->sortByDesc('scheduled_at');
                    @endphp
                    
                    @if($appointmentsToday->count() > 0)
                    <div class="appointment-group">
                        <div class="group-header">
                            <h3><i class="fa-solid fa-calendar-day"></i> Hoy</h3>
                            <span class="group-count">{{ $appointmentsToday->count() }}</span>
                        </div>
                        <div class="group-cards">
                            @foreach($appointmentsToday as $appointment)
                                @include('admin.partials.appointment-card', ['appointment' => $appointment])
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($appointmentsTomorrow->count() > 0)
                    <div class="appointment-group">
                        <div class="group-header">
                            <h3><i class="fa-solid fa-calendar-plus"></i> Mañana</h3>
                            <span class="group-count">{{ $appointmentsTomorrow->count() }}</span>
                        </div>
                        <div class="group-cards">
                            @foreach($appointmentsTomorrow as $appointment)
                                @include('admin.partials.appointment-card', ['appointment' => $appointment])
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($appointmentsUpcoming->count() > 0)
                    <div class="appointment-group">
                        <div class="group-header">
                            <h3><i class="fa-solid fa-calendar-days"></i> Próximas</h3>
                            <span class="group-count">{{ $appointmentsUpcoming->count() }}</span>
                        </div>
                        <div class="group-cards">
                            @foreach($appointmentsUpcoming as $appointment)
                                @include('admin.partials.appointment-card', ['appointment' => $appointment])
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($appointmentsPast->count() > 0)
                    <div class="appointment-group group-past">
                        <div class="group-header">
                            <h3><i class="fa-solid fa-clock-rotate-left"></i> Anteriores</h3>
                            <span class="group-count">{{ $appointmentsPast->count() }}</span>
                        </div>
                        <div class="group-cards">
                            @foreach($appointmentsPast as $appointment)
                                @include('admin.partials.appointment-card', ['appointment' => $appointment])
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($appointmentCards->count() === 0)
                        <div class="empty-state">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            <p>No hay citas registradas</p>
                        </div>
                    @endif
                </div>
            </section>

            <!-- Sección Clientes -->
            <section id="clientes" class="content-section">
                <header class="section-header">
                    <div>
                        <h2>Clientes</h2>
                        <p>Gestiona la base de datos de tus clientes</p>
                    </div>
                    <a class="section-btn" href="{{ route('register') }}">
                        <i class="fa-solid fa-user-plus"></i> Nuevo Cliente
                    </a>
                </header>

                <article class="admin-panel">
                    <input id="client-search" class="search-input" type="text" placeholder="Buscar clientes por nombre o email...">
                </article>

                <div class="admin-kpi-grid three">
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--primary">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Total Clientes</p>
                            <strong>{{ $stats['clients_total'] }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--success">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Nuevos Este Mes</p>
                            <strong>{{ $stats['clients_new_month'] }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--info">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Clientes Frecuentes</p>
                            <strong>{{ $stats['clients_frequent'] }}</strong>
                        </div>
                    </article>
                </div>

                <div class="client-grid">
                    @forelse ($clientRows as $client)
                        @php
                            $initials = collect(explode(' ', trim($client->name)))->filter()->map(fn($part) => strtoupper(substr($part, 0, 1)))->take(2)->join('');
                        @endphp
                        <article class="client-card" data-client-text="{{ strtolower($client->name . ' ' . $client->email) }}">
                            <div class="client-avatar">{{ $initials ?: 'CL' }}</div>
                            <div class="client-info">
                                <h4>{{ $client->name }}</h4>
                                <p><i class="fa-solid fa-envelope"></i> {{ $client->email }}</p>
                                <p><i class="fa-solid fa-calendar-check"></i> Última visita: {{ $client->appointments_max_scheduled_at ? \Carbon\Carbon::parse($client->appointments_max_scheduled_at)->format('d/m/Y') : 'Sin historial' }}</p>
                                <div class="client-row">
                                    <span><i class="fa-solid fa-chart-simple"></i> {{ $client->appointments_count }} visitas</span>
                                    <a href="{{ route('admin.clients.show', $client) }}">Ver perfil <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <i class="fa-solid fa-users-slash"></i>
                            <p>No hay clientes aún</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Sección Servicios -->
            <section id="servicios" class="content-section">
                <header class="section-header">
                    <div>
                        <h2>Servicios</h2>
                        <p>Administra los servicios que ofrece tu barbería</p>
                    </div>
                    <a class="section-btn" href="#nuevo-servicio">
                        <i class="fa-solid fa-plus"></i> Nuevo Servicio
                    </a>
                </header>

                <div class="admin-kpi-grid three">
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--primary">
                            <i class="fa-solid fa-scissors"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Total Servicios</p>
                            <strong>{{ $stats['services_total'] }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--success">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Precio Promedio</p>
                            <strong>${{ number_format($stats['services_avg_price'], 2) }}</strong>
                        </div>
                    </article>
                    <article class="admin-kpi-card">
                        <div class="kpi-icon kpi-icon--info">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="kpi-content">
                            <p>Duración promedio</p>
                            <strong>{{ number_format($stats['services_avg_duration'], 0) }} min</strong>
                        </div>
                    </article>
                </div>

                <div class="service-grid-admin">
                    @foreach ($services as $service)
                        <article class="service-admin-card">
                            <div class="service-admin-head">
                                <h4>{{ $service->name }}</h4>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-delete" aria-label="Eliminar servicio">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <p>{{ $service->description ?: 'Servicio profesional de barbería.' }}</p>
                            <div class="service-meta-line">
                                <span><i class="fa-solid fa-clock"></i> Duración</span>
                                <strong>{{ $service->duration_minutes }} min</strong>
                            </div>
                            <div class="service-meta-line alt">
                                <span><i class="fa-solid fa-dollar-sign"></i> Precio</span>
                                <strong>${{ number_format($service->price, 2) }}</strong>
                            </div>
                        </article>
                    @endforeach
                </div>

                <article id="nuevo-servicio" class="admin-panel">
                    <h3><i class="fa-solid fa-plus-circle"></i> Nuevo servicio</h3>
                    <form method="POST" action="{{ route('admin.services.store') }}" class="admin-form grid-two">
                        @csrf
                        <div class="form-group">
                            <label><i class="fa-solid fa-tag"></i> Nombre</label>
                            <input type="text" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fa-solid fa-align-left"></i> Descripción</label>
                            <textarea name="description" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label><i class="fa-solid fa-clock"></i> Duración (min)</label>
                            <input type="number" name="duration_minutes" min="5" max="480" value="{{ old('duration_minutes', 30) }}" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fa-solid fa-dollar-sign"></i> Precio</label>
                            <input type="number" name="price" step="0.01" value="{{ old('price', 0) }}" required>
                        </div>
                        <label class="admin-check">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            <span>Activo</span>
                        </label>
                        <button type="submit"><i class="fa-solid fa-save"></i> Guardar servicio</button>
                    </form>
                </article>
            </section>

            <!-- Sección Barberos -->
            <section id="barberos" class="content-section">
                <header class="section-header">
                    <div>
                        <h2>Barberos</h2>
                        <p>Gestiona el equipo de barberos</p>
                    </div>
                </header>

                <div class="admin-grid-two">
                    <article class="admin-panel">
                        <h3><i class="fa-solid fa-user-tie"></i> Lista de Barberos</h3>
                        <div class="admin-list">
                            @forelse ($barbers as $barber)
                                <div class="admin-list-item">
                                    <div class="admin-list-item__meta">
                                        <h4>{{ $barber->name }}</h4>
                                        <p>
                                            @if($barber->email)
                                                <i class="fa-solid fa-envelope"></i> {{ $barber->email }}
                                            @endif
                                            @if($barber->email && $barber->phone) â€¢ @endif
                                            @if($barber->phone)
                                                <i class="fa-solid fa-phone"></i> {{ $barber->phone }}
                                            @endif
                                            @if(!$barber->email && !$barber->phone)
                                                <i class="fa-solid fa-circle-info"></i> Sin información de contacto
                                            @endif
                                        </p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.barbers.destroy', $barber) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="danger-btn">
                                            <i class="fa-solid fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <i class="fa-solid fa-user-slash"></i>
                                    <p>No hay barberos</p>
                                </div>
                            @endforelse
                        </div>
                    </article>
                    <article class="admin-panel">
                        <h3><i class="fa-solid fa-user-plus"></i> Nuevo barbero</h3>
                        <form method="POST" action="{{ route('admin.barbers.store') }}" class="admin-form">
                            @csrf
                            <div class="form-group">
                                <label><i class="fa-solid fa-user"></i> Nombre</label>
                                <input type="text" name="name" value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-align-left"></i> Bio</label>
                                <textarea name="bio" rows="3">{{ old('bio') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-phone"></i> Teléfono</label>
                                <input type="text" name="phone" value="{{ old('phone') }}">
                            </div>
                            <div class="form-group">
                                <label><i class="fa-solid fa-envelope"></i> Email</label>
                                <input type="email" name="email" value="{{ old('email') }}">
                            </div>
                            <label class="admin-check">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                <span>Activo</span>
                            </label>
                            <button type="submit"><i class="fa-solid fa-save"></i> Guardar barbero</button>
                        </form>
                    </article>
                </div>
            </section>
        </div>
    </main>

    <script>
        (() => {
            const reminderBaseUrl = @json(url('/admin/citas'));
            // Navegación entre secciones
            const navLinks = document.querySelectorAll('.navbar-link');
            const sections = document.querySelectorAll('.content-section');

            const activateSection = (targetSection) => {
                navLinks.forEach(l => l.classList.remove('active'));
                navLinks.forEach(l => {
                    if (l.dataset.section === targetSection) {
                        l.classList.add('active');
                    }
                });

                sections.forEach(section => {
                    if (section.id === targetSection) {
                        section.classList.add('active');
                    } else {
                        section.classList.remove('active');
                    }
                });

                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            navLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetSection = link.dataset.section;
                    activateSection(targetSection);
                });
            });

            document.querySelectorAll('.notification-link[data-section]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const targetSection = link.dataset.section;
                    activateSection(targetSection);
                });
            });

            // Notificaciones
            const notificationToggle = document.getElementById('notification-toggle');
            const notificationPanel = document.getElementById('notification-panel');
            const closeNotifications = () => {
                if (!notificationPanel) return;
                notificationPanel.hidden = true;
                notificationToggle?.setAttribute('aria-expanded', 'false');
            };
            const openNotifications = () => {
                if (!notificationPanel) return;
                notificationPanel.hidden = false;
                notificationToggle?.setAttribute('aria-expanded', 'true');
            };

            if (notificationToggle && notificationPanel) {
                notificationToggle.addEventListener('click', (event) => {
                    event.stopPropagation();
                    if (notificationPanel.hidden) {
                        openNotifications();
                    } else {
                        closeNotifications();
                    }
                });

                notificationPanel.addEventListener('click', (event) => {
                    event.stopPropagation();
                });

                document.addEventListener('click', () => {
                    closeNotifications();
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeNotifications();
                    }
                });
            }

            // Filtros de citas
            const statusButtons = document.querySelectorAll('[data-status-filter]');
            const dayButtons = document.querySelectorAll('[data-day-filter]');
            const cards = document.querySelectorAll('.appt-card');
            let statusFilter = 'all';
            let dayFilter = 'all';

            const applyFilters = () => {
                cards.forEach((card) => {
                    const statusMatch = statusFilter === 'all' || card.dataset.status === statusFilter;
                    const dayMatch = dayFilter === 'all' || card.dataset.day === dayFilter;
                    card.style.display = statusMatch && dayMatch ? '' : 'none';
                });
            };

            statusButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    statusButtons.forEach((item) => item.classList.remove('is-on'));
                    btn.classList.add('is-on');
                    statusFilter = btn.dataset.statusFilter;
                    applyFilters();
                });
            });

            dayButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    dayButtons.forEach((item) => item.classList.remove('is-on'));
                    btn.classList.add('is-on');
                    dayFilter = btn.dataset.dayFilter;
                    applyFilters();
                });
            });

            // Búsqueda de clientes
            const searchInput = document.getElementById('client-search');
            const clientCards = document.querySelectorAll('.client-card');
            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    const term = searchInput.value.trim().toLowerCase();
                    clientCards.forEach((card) => {
                        card.style.display = card.dataset.clientText.includes(term) ? '' : 'none';
                    });
                });
            }

            // Eliminar citas
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || document.querySelector('input[name="_token"]')?.value;
            const deleteForms = document.querySelectorAll('.js-delete-appointment');
            deleteForms.forEach((form) => {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    if (!window.confirm('¿Deseas cancelar y eliminar esta reserva?')) return;

                    const card = form.closest('.appt-card');
                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrf || '',
                                'Accept': 'application/json',
                                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                            },
                            body: '_method=DELETE',
                        });

                        if (!response.ok) {
                            throw new Error('No se pudo eliminar la reserva.');
                        }

                        card?.remove();
                    } catch (error) {
                        alert('No se pudo eliminar la reserva. Intenta de nuevo.');
                    }
                });
            });

            // Funciones de Recordatorio
            window.createReminder = async function(appointmentId, clientName) {
                if (!confirm(`¿Crear un recordatorio para ${clientName}?`)) return;
                
                try {
                    const response = await fetch(`${reminderBaseUrl}/${appointmentId}/crear-recordatorio`, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrf || '',
                            'Accept': 'application/json',
                        },
                    });
                    
                    const data = await response.json();
                    if (data.ok) {
                        alert(`Recordatorio creado\n\nCliente: ${clientName}\nCreado: ${data.reminder_created_at_human}`);
                        location.reload();
                    } else {
                        alert('Aviso: ' + data.message);
                    }
                } catch (error) {
                    alert('Error al crear el recordatorio.');
                }
            };

            window.showReminder = async function(appointmentId, clientName, appointmentDate) {
                try {
                    const response = await fetch(`${reminderBaseUrl}/${appointmentId}/ver-recordatorio`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });
                    
                    const data = await response.json();
                    if (data.ok) {
                        const reminder = data.reminder;
                        const statusText = reminder.sent ? 'Enviado' : 'Pendiente';
                        const sentInfo = reminder.sent ? `\nEnviado: ${reminder.sent_at_human}` : '';
                        alert(`Información del Recordatorio\n\nCliente: ${clientName}\nCita: ${appointmentDate}\n\nCreado: ${reminder.created_at_human}\nEstado: ${statusText}${sentInfo}`);
                    } else {
                        alert('Aviso: ' + data.message);
                    }
                } catch (error) {
                    alert('Error al obtener información del recordatorio.');
                }
            };

            window.sendReminder = async function(appointmentId, clientName) {
                if (!confirm(`¿Enviar recordatorio a ${clientName}?`)) return;
                
                try {
                    const response = await fetch(`${reminderBaseUrl}/${appointmentId}/enviar-recordatorio`, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrf || '',
                            'Accept': 'application/json',
                        },
                    });
                    
                    const data = await response.json();
                    if (data.ok) {
                        alert(`Recordatorio enviado\n\nCliente: ${clientName}\nEnviado: ${data.reminder_sent_at_human}`);
                        location.reload();
                    } else {
                        alert('Aviso: ' + data.message);
                    }
                } catch (error) {
                    alert('Error al enviar el recordatorio.');
                }
            };
        })();
    </script>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>














