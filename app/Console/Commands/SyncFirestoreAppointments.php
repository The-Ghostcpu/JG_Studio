<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Services\FirestoreAppointmentSync;
use Illuminate\Console\Command;

class SyncFirestoreAppointments extends Command
{
    protected $signature = 'firestore:sync-appointments {--id=} {--limit=200}';

    protected $description = 'Sincroniza citas existentes a Firestore (lienzo_clientes).';

    public function handle(FirestoreAppointmentSync $sync): int
    {
        $id = $this->option('id');
        $limit = (int) $this->option('limit');

        $query = Appointment::query()
            ->with(['user', 'barber', 'services'])
            ->orderBy('id');

        if ($id) {
            $query->whereKey($id);
        } else {
            $query->limit(max(1, $limit));
        }

        $appointments = $query->get();
        if ($appointments->isEmpty()) {
            $this->warn('No se encontraron citas para sincronizar.');
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($appointments->count());
        $bar->start();

        foreach ($appointments as $appointment) {
            $sync->syncAppointment($appointment, null);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Sincronizacion completada.');

        return self::SUCCESS;
    }
}
