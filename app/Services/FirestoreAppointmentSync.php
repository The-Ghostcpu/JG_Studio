<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirestoreAppointmentSync
{
    public function syncAppointment(Appointment $appointment, ?string $haircutName = null): void
    {
        $projectId = config('services.firebase.project_id');
        $apiKey = config('services.firebase.api_key');

        if (!$projectId || !$apiKey) {
            return;
        }

        $serviceLabel = $haircutName ?: 'Cita de barberia';
        $extraServices = $appointment->services->pluck('name')->filter()->values()->all();
        if (!empty($extraServices)) {
            $serviceLabel .= ' + ' . implode(', ', $extraServices);
        } elseif (!$haircutName) {
            $existingService = $this->fetchExistingServiceLabel($projectId, $apiKey, $appointment->id);
            if ($existingService) {
                $serviceLabel = $existingService;
            }
        }

        $payload = [
            'fields' => [
                'appointment_id' => ['integerValue' => (string) $appointment->id],
                'user_id' => ['integerValue' => (string) ($appointment->user_id ?? 0)],
                'barber_id' => ['integerValue' => (string) ($appointment->barber_id ?? 0)],
                'nombre' => ['stringValue' => (string) ($appointment->user->name ?? 'Cliente')],
                'correo' => ['stringValue' => (string) ($appointment->user->email ?? '')],
                'servicio' => ['stringValue' => $serviceLabel],
                'barbero' => ['stringValue' => (string) ($appointment->barber->name ?? 'Sin barbero')],
                'fecha' => ['stringValue' => (string) optional($appointment->scheduled_at)->toDateTimeString()],
                'total_amount' => ['doubleValue' => (float) ($appointment->total_amount ?? 0)],
                'total_duration_minutes' => ['integerValue' => (string) ($appointment->total_duration_minutes ?? 0)],
                'notas' => ['stringValue' => (string) ($appointment->notes ?? '')],
                'status' => ['stringValue' => (string) $appointment->status],
                'payment_status' => ['stringValue' => (string) $appointment->payment_status],
                'payment_method' => ['stringValue' => (string) $appointment->payment_method],
                'payment_reference' => ['stringValue' => (string) ($appointment->payment_reference ?? '')],
                'payment_capture_id' => ['stringValue' => (string) ($appointment->payment_capture_id ?? '')],
                'confirmed_at' => ['stringValue' => (string) optional($appointment->confirmed_at)->toDateTimeString()],
                'cancelled_at' => ['stringValue' => (string) optional($appointment->cancelled_at)->toDateTimeString()],
                'cancellation_reason' => ['stringValue' => (string) ($appointment->cancellation_reason ?? '')],
                'origen' => ['stringValue' => 'agendar-cita-laravel'],
                'createdAt' => ['timestampValue' => optional($appointment->created_at)->toIso8601String() ?? now()->toIso8601String()],
                'updatedAt' => ['timestampValue' => now()->toIso8601String()],
            ],
        ];

        $this->upsertDocument($projectId, $apiKey, $appointment->id, $payload);
    }

    public function syncPaymentStatus(Appointment $appointment): void
    {
        $projectId = config('services.firebase.project_id');
        $apiKey = config('services.firebase.api_key');

        if (!$projectId || !$apiKey) {
            return;
        }

        $payload = [
            'fields' => [
                'appointment_id' => ['integerValue' => (string) $appointment->id],
                'status' => ['stringValue' => (string) $appointment->status],
                'payment_status' => ['stringValue' => (string) $appointment->payment_status],
                'payment_method' => ['stringValue' => (string) $appointment->payment_method],
                'payment_reference' => ['stringValue' => (string) ($appointment->payment_reference ?? '')],
                'payment_capture_id' => ['stringValue' => (string) ($appointment->payment_capture_id ?? '')],
                'confirmed_at' => ['stringValue' => (string) optional($appointment->confirmed_at)->toDateTimeString()],
                'cancelled_at' => ['stringValue' => (string) optional($appointment->cancelled_at)->toDateTimeString()],
                'cancellation_reason' => ['stringValue' => (string) ($appointment->cancellation_reason ?? '')],
                'updatedAt' => ['timestampValue' => now()->toIso8601String()],
            ],
        ];

        $this->upsertDocument(
            projectId: $projectId,
            apiKey: $apiKey,
            appointmentId: $appointment->id,
            payload: $payload,
            updateFieldPaths: [
                'appointment_id',
                'status',
                'payment_status',
                'payment_method',
                'payment_reference',
                'payment_capture_id',
                'confirmed_at',
                'cancelled_at',
                'cancellation_reason',
                'updatedAt',
            ]
        );
    }

    private function upsertDocument(
        string $projectId,
        string $apiKey,
        int $appointmentId,
        array $payload,
        ?array $updateFieldPaths = null
    ): void
    {
        $baseUrl = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/lienzo_clientes/appointment_%d',
            $projectId,
            $appointmentId
        );
        $query = 'key=' . rawurlencode($apiKey);
        foreach (($updateFieldPaths ?? []) as $path) {
            $query .= '&updateMask.fieldPaths=' . rawurlencode($path);
        }
        $url = $baseUrl . '?' . $query;

        try {
            Http::connectTimeout(1)->timeout(3)->patch($url, $payload)->throw();
        } catch (\Throwable $e) {
            Log::warning('No se pudo sincronizar cita a Firestore.', [
                'appointment_id' => $appointmentId,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function fetchExistingServiceLabel(string $projectId, string $apiKey, int $appointmentId): ?string
    {
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/lienzo_clientes/appointment_%d?key=%s',
            $projectId,
            $appointmentId,
            rawurlencode($apiKey)
        );

        try {
            $response = Http::timeout(8)->get($url);
            if (!$response->ok()) {
                return null;
            }
            $json = $response->json();
            return $json['fields']['servicio']['stringValue'] ?? null;
        } catch (\Throwable) {
            return null;
        }
    }
}
