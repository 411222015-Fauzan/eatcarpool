<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik')->unique()->nullable()->after('name');
            $table->string('jabatan')->nullable()->after('nik');
            $table->string('dept_divisi')->nullable()->after('jabatan');
            $table->string('no_hp')->nullable()->after('dept_divisi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'jabatan', 'dept_divisi', 'no_hp']);
        });
    }
};
