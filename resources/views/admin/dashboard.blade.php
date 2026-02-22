<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Lienzo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,600,700|poppins:300,400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styleH.css') }}?v={{ filemtime(public_path('css/styleH.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin-body">
    @php
        $appointmentCards = $todayAppointments->merge($upcomingAppointments)->unique('id')->sortBy('scheduled_at');
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="admin-brand__icon">L</div>
                <div>
                    <h1>BarberPro</h1>
                    <p>Panel de administracion</p>
                </div>
            </div>

            <nav class="admin-nav" aria-label="Navegacion admin">
                <a href="#dashboard" class="is-active">
                    <span class="nav-dot"></span> Dashboard
                </a>
                <a href="#citas">
                    <span class="nav-dot"></span> Citas
                </a>
                <a href="#clientes">
                    <span class="nav-dot"></span> Clientes
                </a>
                <a href="#servicios">
                    <span class="nav-dot"></span> Servicios
                </a>
                <a href="#barberos">
                    <span class="nav-dot"></span> Barberos
                </a>
                <a href="#productos">
                    <span class="nav-dot"></span> Productos
                </a>
            </nav>

            <div class="admin-sidebar__footer">
                <div>
                    <p>Horario de hoy</p>
                    <span>9:00 AM - 8:00 PM</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Cerrar sesion</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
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

            <section id="dashboard" class="admin-section">
                <header class="section-head">
                    <div>
                        <h2>Dashboard</h2>
                        <p>Vista general de operacion</p>
                    </div>
                </header>
                <div class="admin-kpi-grid">
                    <article class="admin-kpi-card">
                        <p>Citas hoy</p>
                        <strong>{{ $stats['appointments_today'] }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Proximas 24h</p>
                        <strong>{{ $stats['appointments_tomorrow'] }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Ingreso de hoy</p>
                        <strong>${{ number_format($stats['income_today'], 2) }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Pendientes</p>
                        <strong>{{ $stats['pending_total'] }}</strong>
                    </article>
                </div>
            </section>

            <section id="citas" class="admin-section">
                <header class="section-head">
                    <div>
                        <h2>Citas</h2>
                        <p>Gestiona todas las citas de tu barberia</p>
                    </div>
                    <a class="section-btn" href="{{ route('appointments.create') }}">+ Nueva Cita</a>
                </header>

                <article class="admin-panel">
                    <div class="filters-wrap">
                        <button type="button" class="chip-btn is-on" data-status-filter="all">Todas</button>
                        <button type="button" class="chip-btn" data-status-filter="confirmed">Confirmadas</button>
                        <button type="button" class="chip-btn" data-status-filter="pending">Pendientes</button>
                        <button type="button" class="chip-btn" data-status-filter="cancelled">Canceladas</button>
                    </div>
                </article>

                <article class="admin-panel">
                    <div class="filters-wrap alt">
                        <button type="button" class="chip-btn is-on" data-day-filter="all">Todas</button>
                        <button type="button" class="chip-btn" data-day-filter="today">Hoy ({{ $stats['appointments_today'] }})</button>
                        <button type="button" class="chip-btn" data-day-filter="tomorrow">Manana ({{ $stats['appointments_tomorrow'] }})</button>
                        <button type="button" class="chip-btn" data-day-filter="upcoming">Proximas</button>
                    </div>
                </article>

                <div class="admin-list appointments-list">
                    @forelse ($appointmentCards as $appointment)
                        @php
                            $scheduledAt = $appointment->scheduled_at;
                            $dayBucket = 'upcoming';
                            if ($scheduledAt && $scheduledAt->isToday()) {
                                $dayBucket = 'today';
                            } elseif ($scheduledAt && $scheduledAt->isTomorrow()) {
                                $dayBucket = 'tomorrow';
                            }
                        @endphp
                        <article class="admin-list-item appt-card" data-status="{{ $appointment->status }}" data-day="{{ $dayBucket }}">
                            <div class="admin-list-item__meta">
                                <h4>
                                    {{ $appointment->user->name ?? 'Cliente sin cuenta' }}
                                    <span class="status-pill is-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                                </h4>
                                <p>Servicio: {{ $appointment->services->pluck('name')->join(', ') ?: 'Sin servicios extra' }}</p>
                                <p>Barbero: {{ $appointment->barber->name ?? 'Sin barbero' }}</p>
                                <p>Fecha: {{ $scheduledAt?->format('d/m/Y \\a \\l\\a\\s H:i') }}</p>
                                <p>Precio: ${{ number_format((float) $appointment->total_amount, 2) }}</p>
                            </div>
                            <div class="admin-list-item__actions vertical">
                                <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit">Confirmar</button>
                                </form>
                                <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="pending">
                                    <button type="submit" class="secondary">Pendiente</button>
                                </form>
                                <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="danger">Cancelar</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="admin-empty">No hay citas registradas.</p>
                    @endforelse
                </div>
            </section>

            <section id="clientes" class="admin-section">
                <header class="section-head">
                    <div>
                        <h2>Clientes</h2>
                        <p>Gestiona la base de datos de tus clientes</p>
                    </div>
                    <a class="section-btn" href="{{ route('register') }}">+ Nuevo Cliente</a>
                </header>

                <article class="admin-panel">
                    <input id="client-search" class="search-input" type="text" placeholder="Buscar clientes por nombre o email...">
                </article>

                <div class="admin-kpi-grid three">
                    <article class="admin-kpi-card">
                        <p>Total Clientes</p>
                        <strong>{{ $stats['clients_total'] }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Nuevos Este Mes</p>
                        <strong>{{ $stats['clients_new_month'] }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Clientes Frecuentes</p>
                        <strong>{{ $stats['clients_frequent'] }}</strong>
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
                                <p>{{ $client->email }}</p>
                                <p>Ultima visita: {{ $client->appointments_max_scheduled_at ? \Carbon\Carbon::parse($client->appointments_max_scheduled_at)->format('d/m/Y') : 'Sin historial' }}</p>
                                <div class="client-row">
                                    <span>{{ $client->appointments_count }} visitas</span>
                                    <a href="#citas">Ver perfil</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="admin-empty">No hay clientes aun.</p>
                    @endforelse
                </div>
            </section>

            <section id="servicios" class="admin-section">
                <header class="section-head">
                    <div>
                        <h2>Servicios</h2>
                        <p>Administra los servicios que ofrece tu barberia</p>
                    </div>
                    <a class="section-btn" href="#nuevo-servicio">+ Nuevo Servicio</a>
                </header>

                <div class="admin-kpi-grid three">
                    <article class="admin-kpi-card">
                        <p>Total Servicios</p>
                        <strong>{{ $stats['services_total'] }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Precio Promedio</p>
                        <strong>${{ number_format($stats['services_avg_price'], 2) }}</strong>
                    </article>
                    <article class="admin-kpi-card">
                        <p>Duracion Promedio</p>
                        <strong>{{ number_format($stats['services_avg_duration'], 0) }} min</strong>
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
                                    <button type="submit" class="icon-delete" aria-label="Eliminar servicio">Eliminar</button>
                                </form>
                            </div>
                            <p>{{ $service->description ?: 'Servicio profesional de barberia.' }}</p>
                            <div class="service-meta-line">
                                <span>Duracion</span>
                                <strong>{{ $service->duration_minutes }} min</strong>
                            </div>
                            <div class="service-meta-line alt">
                                <span>Precio</span>
                                <strong>${{ number_format($service->price, 2) }}</strong>
                            </div>
                        </article>
                    @endforeach
                </div>

                <article id="nuevo-servicio" class="admin-panel">
                    <h3>Nuevo servicio</h3>
                    <form method="POST" action="{{ route('admin.services.store') }}" class="admin-form grid-two">
                        @csrf
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        <label>Descripcion</label>
                        <textarea name="description" rows="3">{{ old('description') }}</textarea>
                        <label>Duracion (min)</label>
                        <input type="number" name="duration_minutes" min="5" max="480" value="{{ old('duration_minutes', 30) }}" required>
                        <label>Precio</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', 0) }}" required>
                        <label class="admin-check">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            Activo
                        </label>
                        <button type="submit">Guardar servicio</button>
                    </form>
                </article>
            </section>

            <section id="barberos" class="admin-section admin-grid-two">
                <article class="admin-panel">
                    <h3>Barberos</h3>
                    <div class="admin-list">
                        @forelse ($barbers as $barber)
                            <div class="admin-list-item">
                                <div class="admin-list-item__meta">
                                    <h4>{{ $barber->name }}</h4>
                                    <p>{{ $barber->email ?? 'Sin email' }} - {{ $barber->phone ?? 'Sin telefono' }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.barbers.destroy', $barber) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Eliminar</button>
                                </form>
                            </div>
                        @empty
                            <p class="admin-empty">No hay barberos.</p>
                        @endforelse
                    </div>
                </article>
                <article class="admin-panel">
                    <h3>Nuevo barbero</h3>
                    <form method="POST" action="{{ route('admin.barbers.store') }}" class="admin-form">
                        @csrf
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        <label>Bio</label>
                        <textarea name="bio" rows="3">{{ old('bio') }}</textarea>
                        <label>Telefono</label>
                        <input type="text" name="phone" value="{{ old('phone') }}">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}">
                        <label class="admin-check">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            Activo
                        </label>
                        <button type="submit">Guardar barbero</button>
                    </form>
                </article>
            </section>

            <section id="productos" class="admin-section admin-grid-two">
                <article class="admin-panel">
                    <h3>Productos</h3>
                    <div class="admin-list">
                        @forelse ($products as $product)
                            @php
                                $productImage = $product->image_url
                                    ? (str_starts_with($product->image_url, 'http') ? $product->image_url : asset($product->image_url))
                                    : asset('images/placeholder-cut.svg');
                            @endphp
                            <div class="admin-list-item">
                                <img class="product-thumb" src="{{ $productImage }}" alt="{{ $product->name }}">
                                <div class="admin-list-item__meta">
                                    <h4>{{ $product->name }}</h4>
                                    <p>${{ number_format($product->price, 2) }} - {{ $product->is_featured ? 'Destacado' : 'Normal' }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger-btn">Eliminar</button>
                                </form>
                            </div>
                        @empty
                            <p class="admin-empty">No hay productos.</p>
                        @endforelse
                    </div>
                </article>
                <article class="admin-panel">
                    <h3>Nuevo producto</h3>
                    <form method="POST" action="{{ route('admin.products.store') }}" class="admin-form" enctype="multipart/form-data">
                        @csrf
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        <label>Descripcion</label>
                        <textarea name="description" rows="3">{{ old('description') }}</textarea>
                        <label>Precio</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', 0) }}" required>
                        <label>Imagen del producto</label>
                        <input type="file" name="image" accept="image/*" required>
                        <label class="admin-check">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))>
                            Destacado
                        </label>
                        <label class="admin-check">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            Activo
                        </label>
                        <button type="submit">Guardar producto</button>
                    </form>
                </article>
            </section>
        </main>
    </div>

    <script>
        (() => {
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
        })();
    </script>
</body>
</html>
