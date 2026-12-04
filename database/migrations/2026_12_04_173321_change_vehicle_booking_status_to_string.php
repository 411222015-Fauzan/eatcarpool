<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicle_bookings', function (Blueprint $table) {
            $table->string('status')
                ->default('menunggu_atasan')
                ->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan tipe enum karena status
        // dibatalkan mungkin sudah digunakan.
    }
};