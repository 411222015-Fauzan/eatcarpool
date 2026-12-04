<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_kendaraan'); // Misal: Toyota Avanza, Innova Reborn, Daihatsu Gran Max
            $table->string('no_polisi')->unique(); // Misal: B 1234 XYZ
            $table->enum('tipe_nopol', ['ganjil', 'genap']); // Untuk filter permintaan Ganjil/Genap
            $table->integer('kapasitas')->default(4);
            $table->integer('kilometer_terakhir')->default(0);
            $table->enum('status', ['tersedia', 'perawatan', 'nonaktif'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
