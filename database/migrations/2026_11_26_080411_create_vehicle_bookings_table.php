<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('no_dokumen')->default('FRM-HC-019');
            $table->string('kode_booking')->unique(); // Misal: REQ-20261126-001
            
            // Relasi Peminjam & Unit
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();

            // Kebutuhan Peminjaman (Sesuai Form)
            $table->date('tanggal_pengajuan');
            $table->text('kebutuhan_peminjaman');
            $table->string('tujuan');
            $table->date('tanggal_pelaksanaan');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->boolean('butuh_supir')->default(false);
            $table->enum('permintaan_nopol', ['ganjil', 'genap', 'bebas'])->default('bebas');

            // Alur Status & Persetujuan
            $table->enum('status', [
                'menunggu_atasan',
                'menunggu_manager',
                'disetujui',
                'sedang_digunakan',
                'selesai',
                'ditolak'
            ])->default('menunggu_atasan');

            $table->foreignId('atasan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('atasan_approved_at')->nullable();

            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('manager_approved_at')->nullable();

            $table->foreignId('koordinator_keluar_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('serah_terima_keluar_at')->nullable();

            $table->foreignId('koordinator_kembali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('serah_terima_kembali_at')->nullable();

            $table->text('alasan_penolakan')->nullable();

            // Checklist Kondisi Kendaraan - SEBELUM
            $table->string('bensin_sebelum')->nullable(); // E, 1/4, 1/2, 3/4, F
            $table->integer('km_sebelum')->nullable();
            $table->string('kondisi_depan_sebelum')->nullable();
            $table->string('kondisi_belakang_sebelum')->nullable();
            $table->string('kondisi_kiri_sebelum')->nullable();
            $table->string('kondisi_kanan_sebelum')->nullable();

            // Checklist Kondisi Kendaraan - SESUDAH
            $table->string('bensin_sesudah')->nullable();
            $table->integer('km_sesudah')->nullable();
            $table->string('kondisi_depan_sesudah')->nullable();
            $table->string('kondisi_belakang_sesudah')->nullable();
            $table->string('kondisi_kiri_sesudah')->nullable();
            $table->string('kondisi_kanan_sesudah')->nullable();

            $table->text('catatan_kondisi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_bookings');
    }
};
