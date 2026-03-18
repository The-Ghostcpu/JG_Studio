@php
    $scheduledAt = $appointment->scheduled_at;
    $paymentStatus = $appointment->payment_status ?? 'unpaid';
    $paymentMethod = $appointment->payment_method ?? 'N/A';
    $hasReminder = !empty($appointment->reminder_created_at);
    $reminderSent = !empty($appointment->reminder_sent);
@endphp
<article class="appt-card-organized" data-status="{{ $appointment->status }}" data-appointment-id="{{ $appointment->id }}">
    <div class="appt-organized-status">
        <span class="status-pill is-{{ $appointment->status }}">
            @if($appointment->status === 'confirmed')
                <i class="fa-solid fa-circle-check"></i>
            @elseif($appointment->status === 'pending')
                <i class="fa-solid fa-clock"></i>
            @else
                <i class="fa-solid fa-circle-xmark"></i>
            @endif
        </span>
    </div>
    
    <div class="appt-organized-info">
        <div class="appt-organized-header">
            <h4>{{ $appointment->user->name ?? 'Cliente sin cuenta' }}</h4>
            <span class="appt-organized-id">SJT{{ $appointment->id }}</span>
        </div>
        
        <div class="appt-organized-details">
            <span class="detail-badge">
                <i class="fa-solid fa-calendar"></i>
                {{ $scheduledAt?->format('d/m/Y') }}
            </span>
            <span class="detail-badge">
                <i class="fa-solid fa-clock"></i>
                {{ $scheduledAt?->format('H:i') }}
            </span>
            <span class="detail-badge">
                <i class="fa-solid fa-user-tie"></i>
                {{ $appointment->barber->name ?? 'Sin asignar' }}
            </span>
            <span class="detail-badge">
                <i class="fa-solid fa-scissors"></i>
                {{ $appointment->services->pluck('name')->join(', ') ?: 'Corte básico' }}
            </span>
            <span class="detail-badge payment-badge @if($paymentStatus === 'paid') paid @else unpaid @endif">
                <i class="fa-solid fa-credit-card"></i>
                {{ $paymentMethod === 'bank_transfer' ? 'Transferencia' : ($paymentMethod === 'paypal' ? 'PayPal' : ($paymentMethod === 'stripe_simulation' ? 'Stripe' : 'N/A')) }}
                @if($paymentStatus === 'paid')
                    <i class="fa-solid fa-check-circle"></i>
                @else
                    <i class="fa-solid fa-exclamation-circle"></i>
                @endif
            </span>
        </div>
    </div>
    
    <div class="appt-organized-right">
        <div class="appt-organized-price">
            ${{ number_format((float) $appointment->total_amount, 2) }}
        </div>
        
        <div class="appt-organized-actions">
            @if($appointment->payment_status !== 'paid')
            <form method="POST" action="{{ route('admin.appointments.mark-paid', $appointment) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-icon btn-icon-success" title="Marcar como pagado">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </button>
            </form>
            @endif
            
            @if($appointment->status !== 'confirmed')
            <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="confirmed">
                <button type="submit" class="btn-icon btn-icon-success" title="Confirmar">
                    <i class="fa-solid fa-check"></i>
                </button>
            </form>
            @endif
            
            @if($appointment->status !== 'pending')
            <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="pending">
                <button type="submit" class="btn-icon btn-icon-warning" title="Marcar pendiente">
                    <i class="fa-solid fa-clock"></i>
                </button>
            </form>
            @endif
            
            <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" class="js-delete-appointment">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icon btn-icon-danger" title="Cancelar">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </form>
        </div>
        
        <!-- Botones de Recordatorio -->
        <div class="appt-organized-reminder">
            @if($hasReminder)
                <button type="button" class="btn-reminder btn-reminder-view" 
                        onclick="showReminder({{ $appointment->id }}, '{{ $appointment->user->name ?? 'Cliente sin cuenta' }}', '{{ $scheduledAt?->format('d/m/Y H:i') }}')"
                        title="Ver recordatorio">
                    <i class="fa-solid fa-bell"></i>
                    <span>Ver recordatorio</span>
                </button>
                @if(!$reminderSent)
                    <button type="button" class="btn-reminder btn-reminder-send" 
                            onclick="sendReminder({{ $appointment->id }}, '{{ $appointment->user->name ?? 'Cliente sin cuenta' }}')"
                            title="Enviar recordatorio">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Enviar</span>
                    </button>
                @else
                    <span class="reminder-sent-badge">
                        <i class="fa-solid fa-check-circle"></i> Enviado
                    </span>
                @endif
            @else
                <button type="button" class="btn-reminder btn-reminder-create" 
                        onclick="createReminder({{ $appointment->id }}, '{{ $appointment->user->name ?? 'Cliente sin cuenta' }}')"
                        title="Crear recordatorio">
                    <i class="fa-regular fa-bell"></i>
                    <span>Recordatorio</span>
                </button>
            @endif
        </div>
    </div>
</article>





