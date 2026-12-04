<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'jenis_kendaraan',
    'no_polisi',
    'tipe_nopol',
    'kapasitas',
    'kilometer_terakhir',
    'status',
])]
class Vehicle extends Model
{
    public function bookings()
    {
        return $this->hasMany(VehicleBooking::class);
    }

    public function maintenances()
    {
        return $this->hasMany(VehicleMaintenance::class);
    }

    /**
     * Menampilkan kendaraan yang tidak memiliki booking
     * aktif pada tanggal tertentu.
     */
    public function scopeAvailableOnDate($query, $tanggalPelaksanaan)
    {
        return $query
            ->where('status', 'tersedia')
            ->whereDoesntHave('bookings', function ($q) use ($tanggalPelaksanaan) {
                $q->whereDate('tanggal_pelaksanaan', $tanggalPelaksanaan)
                    ->whereIn('status', [
                        'menunggu_atasan',
                        'menunggu_manager',
                        'disetujui',
                        'sedang_digunakan',
                    ]);
            })
            ->whereDoesntHave('maintenances', function ($q) use ($tanggalPelaksanaan) {
                $awalHari = $tanggalPelaksanaan . ' 00:00:00';
                $akhirHari = $tanggalPelaksanaan . ' 23:59:59';

                $q->whereIn('status', [
                    VehicleMaintenance::STATUS_DIJADWALKAN,
                    VehicleMaintenance::STATUS_BERLANGSUNG,
                ])
                ->where('mulai_at', '<=', $akhirHari)
                ->where(function ($subQuery) use ($awalHari) {
                    $subQuery->whereNull('selesai_at')
                        ->orWhere('selesai_at', '>=', $awalHari);
                });
            });
    }
}
