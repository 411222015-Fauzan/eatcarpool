<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'vehicle_id',
    'jenis_perawatan',
    'tipe_perawatan',
    'mulai_at',
    'selesai_at',
    'keterangan',
    'status',
    'created_by',
])]
class VehicleMaintenance extends Model
{
    // Pilihan tipe perawatan
    public const TIPE_TERJADWAL = 'terjadwal';
    public const TIPE_MENDADAK = 'mendadak';

    // Pilihan status perawatan
    public const STATUS_DIJADWALKAN = 'dijadwalkan';
    public const STATUS_BERLANGSUNG = 'berlangsung';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected function casts(): array
    {
        return [
            'mulai_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    // Relasi ke kendaraan
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Relasi ke akun GA yang membuat jadwal
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
