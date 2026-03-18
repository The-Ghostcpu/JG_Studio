<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->timestamp('reminder_created_at')->nullable()->after('notes')->comment('Fecha cuando se creó el recordatorio');
            $table->boolean('reminder_sent')->default(false)->after('reminder_created_at')->comment('Indica si el recordatorio ha sido enviado');
            $table->timestamp('reminder_sent_at')->nullable()->after('reminder_sent')->comment('Fecha cuando se envió el recordatorio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['reminder_created_at', 'reminder_sent', 'reminder_sent_at']);
        });
    }
};