
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_maintenances', function (Blueprint $table) {
            $table->id();

            // Kendaraan yang sedang dirawat
            $table->foreignId('vehicle_id')
                ->constrained('vehicles')
                ->restrictOnDelete();

            // Jenis perawatan
            // Contoh: Service Rutin, Ganti Oli, Perbaikan Mesin
            $table->string('jenis_perawatan');

            // Terjadwal atau mendadak
            $table->string('tipe_perawatan');

            // Waktu mulai dan perkiraan selesai
            $table->dateTime('mulai_at');
            $table->dateTime('selesai_at')->nullable();

            // Keterangan tambahan
            $table->text('keterangan')->nullable();

            // dijadwalkan, berlangsung, selesai, dibatalkan
            $table->string('status')->default('dijadwalkan');

            // GA yang membuat jadwal perawatan
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            // Index untuk membantu pencarian jadwal perawatan
            $table->index(
                ['vehicle_id', 'mulai_at', 'selesai_at'],
                'vehicle_maintenance_schedule_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_maintenances');
    }
};
