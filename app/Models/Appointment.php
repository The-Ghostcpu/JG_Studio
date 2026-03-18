<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo de Cita
 *
 * Representa una cita de barbería con un cliente, barbero y servicios asociados.
 * Incluye información de pago, estado y horarios.
 *
 * @package App\Models
 * @property int $id
 * @property int $user_id
 * @property int $barber_id
 * @property \Carbon\Carbon $scheduled_at
 * @property \Carbon\Carbon|null $ends_at
 * @property int $total_duration_minutes
 * @property float $total_amount
 * @property string $status
 * @property string|null $payment_method
 * @property string|null $payment_status
 * @property string|null $payment_reference
 * @property string|null $payment_capture_id
 * @property \Carbon\Carbon|null $confirmed_at
 * @property \Carbon\Carbon|null $cancelled_at
 * @property string|null $cancellation_reason
 * @property string|null $notes
 */
class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'barber_id',
        'scheduled_at',
        'ends_at',
        'total_duration_minutes',
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_capture_id',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason',
        'notes',
        'reminder_created_at',
        'reminder_sent',
        'reminder_sent_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'ends_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'reminder_created_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'reminder_sent' => 'boolean',
    ];

    /**
     * Relación con el usuario (cliente) de la cita
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el barbero asignado a la cita
     *
     * @return BelongsTo
     */
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    /**
     * Relación muchos a muchos con los servicios de la cita
     *
     * @return BelongsToMany
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'appointment_service')
            ->withPivot(['price', 'duration_minutes'])
            ->withTimestamps();
    }

    /**
     * Relación con los registros de servicios de la cita (tabla pivote)
     *
     * @return HasMany
     */
    public function appointmentServices(): HasMany
    {
        return $this->hasMany(AppointmentService::class);
    }
}
