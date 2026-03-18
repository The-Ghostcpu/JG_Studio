<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AdminNotification;
use App\Models\Barber;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReminderCreatedMail;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();
        $nextSevenDays = $now->copy()->addDays(7);
        $monthStart = $now->copy()->startOfMonth();

        $barbers = Barber::orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        $todayAppointments = Appointment::with(['user', 'barber', 'services'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->get();

        $upcomingAppointments = Appointment::with(['user', 'barber', 'services'])
            ->whereBetween('scheduled_at', [$now, $nextSevenDays])
            ->orderBy('scheduled_at')
            ->limit(20)
            ->get();

        // Citas recién confirmadas (últimas 24 horas) -重要性
        $recentlyConfirmed = Appointment::with(['user', 'barber', 'services'])
            ->where('status', 'confirmed')
            ->whereNotNull('confirmed_at')
            ->where('confirmed_at', '>=', $now->copy()->subHours(24))
            ->orderByDesc('confirmed_at')
            ->limit(5)
            ->get();

        $adminNotifications = AdminNotification::orderByDesc('created_at')
            ->limit(10)
            ->get();

        $clientRows = User::query()
            ->withCount('appointments')
            ->withMax('appointments', 'scheduled_at')
            ->orderByDesc('appointments_count')
            ->limit(12)
            ->get();

        $popularServices = Service::query()
            ->leftJoin('appointment_service', 'services.id', '=', 'appointment_service.service_id')
            ->select([
                'services.id',
                'services.name',
                'services.price',
                'services.duration_minutes',
                DB::raw('COUNT(appointment_service.id) as bookings_count'),
            ])
            ->groupBy('services.id', 'services.name', 'services.price', 'services.duration_minutes')
            ->orderByDesc('bookings_count')
            ->orderBy('services.name')
            ->limit(6)
            ->get();

        $stats = [
            'appointments_today' => (int) Appointment::where('status', 'confirmed')
                ->whereDate('scheduled_at', $today)
                ->count(),
            'appointments_tomorrow' => (int) Appointment::whereDate('scheduled_at', $tomorrow)->count(),
            'appointments_week' => (int) Appointment::whereBetween('scheduled_at', [$now, $nextSevenDays])->count(),
            'income_today' => (float) Appointment::whereDate('scheduled_at', $today)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
            'pending_total' => (int) Appointment::where('status', 'pending')->count(),
            'clients_total' => (int) User::count(),
            'clients_new_month' => (int) User::where('created_at', '>=', $monthStart)->count(),
            'clients_frequent' => (int) User::has('appointments', '>=', 3)->count(),
            'services_total' => (int) Service::count(),
            'services_avg_price' => (float) Service::avg('price'),
            'services_avg_duration' => (float) Service::avg('duration_minutes'),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'todayAppointments' => $todayAppointments,
            'upcomingAppointments' => $upcomingAppointments,
            'recentlyConfirmed' => $recentlyConfirmed,
            'adminNotifications' => $adminNotifications,
            'popularServices' => $popularServices,
            'clientRows' => $clientRows,
            'barbers' => $barbers,
            'services' => $services,
        ]);
    }

    public function showClientProfile(User $user)
    {
        $appointmentHistory = Appointment::query()
            ->with(['barber', 'services'])
            ->where('user_id', $user->id)
            ->orderByDesc('scheduled_at')
            ->get();

        $popularServices = Service::query()
            ->join('appointment_service', 'services.id', '=', 'appointment_service.service_id')
            ->join('appointments', 'appointments.id', '=', 'appointment_service.appointment_id')
            ->where('appointments.user_id', $user->id)
            ->select([
                'services.id',
                'services.name',
                DB::raw('COUNT(appointment_service.id) as bookings_count'),
            ])
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('bookings_count')
            ->orderBy('services.name')
            ->limit(6)
            ->get();

        $contactNotes = Appointment::query()
            ->where('user_id', $user->id)
            ->whereNotNull('notes')
            ->where('notes', '!=', '')
            ->orderByDesc('scheduled_at')
            ->limit(8)
            ->get(['id', 'scheduled_at', 'status', 'notes']);

        $lastVisit = Appointment::query()
            ->where('user_id', $user->id)
            ->max('scheduled_at');

        $lastActivity = Appointment::query()
            ->where('user_id', $user->id)
            ->max('updated_at');

        $stats = [
            'appointments_total' => (int) $appointmentHistory->count(),
            'appointments_confirmed' => (int) $appointmentHistory->where('status', 'confirmed')->count(),
            'appointments_pending' => (int) $appointmentHistory->where('status', 'pending')->count(),
            'amount_total' => (float) $appointmentHistory->sum('total_amount'),
        ];

        return view('admin.client-profile', [
            'client' => $user,
            'stats' => $stats,
            'lastVisit' => $lastVisit ? Carbon::parse($lastVisit) : null,
            'lastActivity' => $lastActivity ? Carbon::parse($lastActivity) : $user->updated_at,
            'popularServices' => $popularServices,
            'contactNotes' => $contactNotes,
            'appointmentHistory' => $appointmentHistory,
        ]);
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled'],
        ]);

        $status = $validated['status'];
        $appointment->status = $status;

        if ($status === 'confirmed') {
            $appointment->confirmed_at = Carbon::now();
            $appointment->cancelled_at = null;
            $appointment->cancellation_reason = null;
            
            // Si la cita se confirma y el pago es por transferencia bancaria,
            // se marca como pagado (asumiendo que el admin recibió el pago)
            if ($appointment->payment_method === 'bank_transfer' && $appointment->payment_status !== 'paid') {
                $appointment->payment_status = 'paid';
            }
        } elseif ($status === 'cancelled') {
            $appointment->cancelled_at = Carbon::now();
            $appointment->confirmed_at = null;
            $appointment->cancellation_reason = 'Cancelada desde panel admin.';
            $appointment->payment_status = 'unpaid';
        } else {
            $appointment->confirmed_at = null;
            $appointment->cancelled_at = null;
            $appointment->cancellation_reason = null;
        }

        $appointment->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Estado de cita actualizado.');
    }

    /**
     * Marcar una cita como pagada manualmente
     */
    public function markAsPaid(Request $request, Appointment $appointment)
    {
        $appointment->update([
            'payment_status' => 'paid',
            'payment_reference' => $appointment->payment_reference ?? 'Pago manual confirmado por admin',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Pago marcado como completado.');
    }

    public function destroyAppointment(Request $request, Appointment $appointment): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $appointmentId = $appointment->id;
        $appointment->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'appointment_id' => $appointmentId,
                'message' => 'La reserva fue cancelada y eliminada.',
            ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'La reserva fue cancelada y eliminada.');
    }

    /**
     * Crear un recordatorio para una cita
     */
    public function createReminder(Request $request, Appointment $appointment): JsonResponse
    {
        // Si ya existe un recordatorio, no crear uno nuevo
        if ($appointment->reminder_created_at) {
            return response()->json([
                'ok' => false,
                'message' => 'Ya existe un recordatorio para esta cita',
                'reminder_created_at' => $appointment->reminder_created_at->toIso8601String(),
            ]);
        }

        $appointment->update([
            'reminder_created_at' => Carbon::now(),
            'reminder_sent' => false,
        ]);

        $clientName = $appointment->user->name ?? 'Cliente sin cuenta';
        $scheduledLabel = $appointment->scheduled_at
            ? $appointment->scheduled_at->format('d/m/Y H:i')
            : 'Sin horario';
        $message = "Recordatorio creado para {$clientName} – {$scheduledLabel}";

        AdminNotification::create([
            'type' => 'reminder',
            'message' => $message,
            'related_id' => $appointment->id,
        ]);

        $adminEmail = User::where('is_admin', true)->orderBy('id')->value('email');
        if ($adminEmail) {
            try {
                Mail::to($adminEmail)->send(new ReminderCreatedMail($message));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'ok' => true,
            'message' => 'Recordatorio creado exitosamente',
            'reminder_created_at' => $appointment->reminder_created_at->toIso8601String(),
            'reminder_created_at_human' => $appointment->reminder_created_at->diffForHumans(),
        ]);
    }

    /**
     * Ver la información del recordatorio de una cita
     */
    public function showReminder(Request $request, Appointment $appointment): JsonResponse
    {
        if (!$appointment->reminder_created_at) {
            return response()->json([
                'ok' => false,
                'message' => 'No existe un recordatorio para esta cita',
                'has_reminder' => false,
            ]);
        }

        return response()->json([
            'ok' => true,
            'has_reminder' => true,
            'reminder' => [
                'created_at' => $appointment->reminder_created_at->toIso8601String(),
                'created_at_formatted' => $appointment->reminder_created_at->format('d/m/Y H:i'),
                'created_at_human' => $appointment->reminder_created_at->diffForHumans(),
                'sent' => $appointment->reminder_sent,
                'sent_at' => $appointment->reminder_sent_at ? $appointment->reminder_sent_at->toIso8601String() : null,
                'sent_at_formatted' => $appointment->reminder_sent_at ? $appointment->reminder_sent_at->format('d/m/Y H:i') : null,
                'sent_at_human' => $appointment->reminder_sent_at ? $appointment->reminder_sent_at->diffForHumans() : null,
            ],
            'appointment' => [
                'id' => $appointment->id,
                'scheduled_at' => $appointment->scheduled_at->toIso8601String(),
                'scheduled_at_formatted' => $appointment->scheduled_at->format('d/m/Y H:i'),
                'user_name' => $appointment->user->name ?? 'Cliente sin cuenta',
                'status' => $appointment->status,
            ],
        ]);
    }

    /**
     * Enviar el recordatorio de una cita
     */
    public function sendReminder(Request $request, Appointment $appointment): JsonResponse
    {
        if (!$appointment->reminder_created_at) {
            return response()->json([
                'ok' => false,
                'message' => 'No existe un recordatorio para esta cita. Debe crear uno primero.',
            ]);
        }

        if ($appointment->reminder_sent) {
            return response()->json([
                'ok' => false,
                'message' => 'El recordatorio ya ha sido enviado',
                'sent_at' => $appointment->reminder_sent_at->toIso8601String(),
            ]);
        }

        // Marcar como enviado
        $appointment->update([
            'reminder_sent' => true,
            'reminder_sent_at' => Carbon::now(),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Recordatorio enviado exitosamente',
            'reminder_sent_at' => $appointment->reminder_sent_at->toIso8601String(),
            'reminder_sent_at_human' => $appointment->reminder_sent_at->diffForHumans(),
        ]);
    }
}
