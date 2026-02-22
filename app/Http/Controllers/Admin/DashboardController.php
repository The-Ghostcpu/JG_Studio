<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Barber;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $products = Product::orderByDesc('is_featured')->orderBy('name')->get();

        $todayAppointments = Appointment::with(['user', 'barber', 'services'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->get();

        $upcomingAppointments = Appointment::with(['user', 'barber', 'services'])
            ->whereBetween('scheduled_at', [$now, $nextSevenDays])
            ->orderBy('scheduled_at')
            ->limit(20)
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
            'appointments_today' => (int) $todayAppointments->count(),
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
            'popularServices' => $popularServices,
            'clientRows' => $clientRows,
            'barbers' => $barbers,
            'services' => $services,
            'products' => $products,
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
        } elseif ($status === 'cancelled') {
            $appointment->cancelled_at = Carbon::now();
            $appointment->confirmed_at = null;
            $appointment->cancellation_reason = 'Cancelada desde panel admin.';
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
}
