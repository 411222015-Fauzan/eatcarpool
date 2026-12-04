<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'no_dokumen', 'kode_booking', 'user_id', 'vehicle_id', 'driver_id',
    'tanggal_pengajuan', 'kebutuhan_peminjaman', 'tujuan', 'tanggal_pelaksanaan',
    'waktu_mulai', 'waktu_selesai', 'butuh_supir', 'permintaan_nopol', 'status',
    'atasan_id', 'atasan_approved_at', 'manager_id', 'manager_approved_at',
    'koordinator_keluar_id', 'serah_terima_keluar_at',
    'koordinator_kembali_id', 'serah_terima_kembali_at', 'alasan_penolakan',
    'bensin_sebelum', 'km_sebelum', 'kondisi_depan_sebelum', 'kondisi_belakang_sebelum',
    'kondisi_kiri_sebelum', 'kondisi_kanan_sebelum',
    'bensin_sesudah', 'km_sesudah', 'kondisi_depan_sesudah', 'kondisi_belakang_sesudah',
    'kondisi_kiri_sesudah', 'kondisi_kanan_sesudah', 'catatan_kondisi',
])]
class VehicleBooking extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_pelaksanaan' => 'date',
            'butuh_supir' => 'boolean',
            'atasan_approved_at' => 'datetime',
            'manager_approved_at' => 'datetime',
            'serah_terima_keluar_at' => 'datetime',
            'serah_terima_kembali_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function atasan()
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
