<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfil Cliente | Lienzo</title>
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/theme-global.css') }}?v={{ filemtime(public_path('css/theme-global.css')) }}">
</head>
<body class="admin-body">
    <main class="admin-main client-profile-main">
        <section class="admin-section">
            <header class="section-head">
                <div>
                    <a href="{{ route('admin.dashboard') }}#clientes" class="back-link">Volver a clientes</a>
                    <h2>{{ $client->name }}</h2>
                    <p>{{ $client->email }}</p>
                </div>
            </header>

            <div class="admin-kpi-grid four">
                <article class="admin-kpi-card">
                    <p>Total citas</p>
                    <strong>{{ $stats['appointments_total'] }}</strong>
                </article>
                <article class="admin-kpi-card">
                    <p>Confirmadas</p>
                    <strong>{{ $stats['appointments_confirmed'] }}</strong>
                </article>
                <article class="admin-kpi-card">
                    <p>Pendientes</p>
                    <strong>{{ $stats['appointments_pending'] }}</strong>
                </article>
                <article class="admin-kpi-card">
                    <p>Total generado</p>
                    <strong>${{ number_format($stats['amount_total'], 2) }}</strong>
                </article>
            </div>
        </section>

        <section class="admin-section admin-grid-two">
            <article class="admin-panel">
                <h3>Contacto, notas y ultima actividad</h3>
                <div class="client-detail-list">
                    <p><strong>Nombre:</strong> {{ $client->name }}</p>
                    <p><strong>Email:</strong> {{ $client->email }}</p>
                    <p><strong>Registrado:</strong> {{ $client->created_at?->format('d/m/Y H:i') }}</p>
                    <p><strong>Ultima visita:</strong> {{ $lastVisit?->format('d/m/Y H:i') ?? 'Sin historial' }}</p>
                    <p><strong>Ultima actividad:</strong> {{ $lastActivity?->format('d/m/Y H:i') ?? 'Sin actividad' }}</p>
                </div>
                <h4>Notas recientes</h4>
                <div class="admin-list">
                    @forelse ($contactNotes as $note)
                        <div class="admin-list-item stacked">
                            <div class="admin-list-item__meta">
                                <p><strong>{{ $note->scheduled_at?->format('d/m/Y H:i') }}</strong> - {{ ucfirst($note->status) }}</p>
                                <p>{{ $note->notes }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="admin-empty">No hay notas registradas en las citas de este cliente.</p>
                    @endforelse
                </div>
            </article>

            <article class="admin-panel">
                <h3>Servicios más solicitados</h3>
                <div class="admin-list">
                    @forelse ($popularServices as $service)
                        <div class="admin-list-item">
                            <div class="admin-list-item__meta">
                                <h4>{{ $service->name }}</h4>
                                <p>Reservado {{ $service->bookings_count }} veces por este cliente.</p>
                            </div>
                        </div>
                    @empty
                        <p class="admin-empty">Este cliente aun no tiene servicios registrados.</p>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="admin-section">
            <header class="section-head">
                <div>
                    <h2>Historial de citas</h2>
                    <p>Detalle cronologico de todas las reservas del cliente</p>
                </div>
            </header>
            <div class="admin-list">
                @forelse ($appointmentHistory as $appointment)
                    <article class="admin-list-item">
                        <div class="admin-list-item__meta">
                            <h4>
                                {{ $appointment->scheduled_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}
                                <span class="status-pill is-{{ $appointment->status }}">
                                    @if($appointment->status === 'confirmed') Confirmada
                                    @elseif($appointment->status === 'pending') Pendiente
                                    @elseif($appointment->status === 'cancelled') Cancelada
                                    @else {{ ucfirst($appointment->status) }}
                                    @endif
                                </span>
                            </h4>
                            <p><strong>Servicios:</strong> {{ $appointment->services->pluck('name')->join(', ') ?: 'Sin servicios extra' }}</p>
                            <p><strong>Barbero:</strong> {{ $appointment->barber->name ?? 'Sin barbero' }}</p>
                            <p><strong>Total:</strong> ${{ number_format((float) $appointment->total_amount, 2) }}</p>
                            <p><strong>Notas:</strong> {{ $appointment->notes ?: 'Sin notas' }}</p>
                        </div>
                    </article>
                @empty
                    <p class="admin-empty">Este cliente no tiene citas registradas.</p>
                @endforelse
            </div>
        </section>
    </main>
    <script src="{{ asset('js/theme-global.js') }}?v={{ filemtime(public_path('js/theme-global.js')) }}"></script>
</body>
</html>






