<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['jenis_kendaraan', 'no_polisi', 'tipe_nopol', 'kapasitas', 'kilometer_terakhir', 'status'])]
class Vehicle extends Model
{
    public function bookings()
    {
        return $this->hasMany(VehicleBooking::class);
    }

    /**
     * Filter kendaraan yang tersedia dan TIDAK sedang dibooking pada tanggal tertentu
     */
    public function scopeAvailableOnDate($query, $tanggalPelaksanaan)
    {
        return $query->where('status', 'tersedia')
            ->whereDoesntHave('bookings', function ($q) use ($tanggalPelaksanaan) {
                $q->whereDate('tanggal_pelaksanaan', $tanggalPelaksanaan)
                  ->whereIn('status', [
                      'menunggu_atasan',
                      'menunggu_manager',
                      'disetujui',
                      'sedang_digunakan',
                  ]);
            });
    }
}
