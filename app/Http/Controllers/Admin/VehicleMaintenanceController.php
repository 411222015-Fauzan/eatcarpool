<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use App\Models\VehicleMaintenance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VehicleMaintenanceController extends Controller
{
    /**
     * Menampilkan jadwal dan riwayat perawatan.
     */
    public function index()
    {
        $maintenances = VehicleMaintenance::with([
            'vehicle',
            'creator',
        ])->latest()->paginate(10);

        $vehicles = Vehicle::orderBy('no_polisi')->get();

        return view('admin.maintenances.index', compact(
            'maintenances',
            'vehicles'
        ));
    }

    /**
     * Menambahkan perawatan terjadwal atau mendadak.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'jenis_perawatan' => 'required|string|max:255',
            'tipe_perawatan' => 'required|in:terjadwal,mendadak',
            'mulai_at' => 'required|date',
            'selesai_at' => 'nullable|date|after:mulai_at',
            'keterangan' => 'nullable|string|max:2000',
        ]);

        // Perawatan terjadwal wajib memiliki perkiraan selesai.
        if (
            $validated['tipe_perawatan'] === 'terjadwal'
            && empty($validated['selesai_at'])
        ) {
            throw ValidationException::withMessages([
                'selesai_at' => 'Perawatan terjadwal wajib memiliki perkiraan waktu selesai.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            // Mengunci kendaraan agar tidak terjadi benturan
            // dengan proses booking atau pencatatan perawatan lain.
            $vehicle = Vehicle::whereKey($validated['vehicle_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($vehicle->status === 'nonaktif') {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Kendaraan berstatus nonaktif dan tidak dapat dijadwalkan untuk perawatan.',
                ]);
            }

            $mulai = Carbon::parse($validated['mulai_at']);
            $selesai = !empty($validated['selesai_at'])
                ? Carbon::parse($validated['selesai_at'])
                : null;

            // Perawatan mendadak langsung berstatus berlangsung.
            // Perawatan terjadwal berstatus dijadwalkan.
            $status = $validated['tipe_perawatan'] === 'mendadak'
                ? VehicleMaintenance::STATUS_BERLANGSUNG
                : VehicleMaintenance::STATUS_DIJADWALKAN;

            // Periksa apakah ada booking yang bertabrakan.
            $this->checkBookingConflict(
                $vehicle->id,
                $mulai,
                $selesai
            );

            // Periksa apakah ada jadwal perawatan lain yang bertabrakan.
            $this->checkMaintenanceConflict(
                $vehicle->id,
                $mulai,
                $selesai
            );

            VehicleMaintenance::create([
                'vehicle_id' => $vehicle->id,
                'jenis_perawatan' => $validated['jenis_perawatan'],
                'tipe_perawatan' => $validated['tipe_perawatan'],
                'mulai_at' => $mulai,
                'selesai_at' => $selesai,
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => $status,
                'created_by' => auth()->id(),
            ]);
        });

        return back()->with(
            'success',
            'Data perawatan kendaraan berhasil ditambahkan.'
        );
    }

    /**
     * Memeriksa benturan dengan booking aktif.
     */
    private function checkBookingConflict(
        int $vehicleId,
        Carbon $mulai,
        ?Carbon $selesai
    ): void {
        $bookings = VehicleBooking::where('vehicle_id', $vehicleId)
            ->whereIn('status', [
                'menunggu_atasan',
                'menunggu_manager',
                'disetujui',
                'sedang_digunakan',
            ])
            ->get();

        foreach ($bookings as $booking) {
            $bookingMulai = Carbon::parse(
                $booking->tanggal_pelaksanaan->format('Y-m-d')
                . ' ' . $booking->waktu_mulai
            );

            $bookingSelesai = Carbon::parse(
                $booking->tanggal_pelaksanaan->format('Y-m-d')
                . ' ' . $booking->waktu_selesai
            );

            // Perawatan tanpa waktu selesai dianggap berlangsung
            // tanpa batas sampai GA menyelesaikannya secara manual.
            $bertabrakan = $selesai === null
                ? $bookingSelesai->gt($mulai)
                : (
                    $bookingMulai->lt($selesai)
                    && $bookingSelesai->gt($mulai)
                );

            if ($bertabrakan) {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Kendaraan sudah memiliki booking aktif pada periode tersebut. Selesaikan penanganan booking terlebih dahulu.',
                ]);
            }
        }
    }

    /**
     * Memeriksa benturan dengan jadwal perawatan lain.
     */
    private function checkMaintenanceConflict(
        int $vehicleId,
        Carbon $mulai,
        ?Carbon $selesai
    ): void {
        $maintenances = VehicleMaintenance::where('vehicle_id', $vehicleId)
            ->whereIn('status', [
                VehicleMaintenance::STATUS_DIJADWALKAN,
                VehicleMaintenance::STATUS_BERLANGSUNG,
            ])
            ->get();

        foreach ($maintenances as $maintenance) {
            $maintenanceMulai = Carbon::parse($maintenance->mulai_at);

            $maintenanceSelesai = $maintenance->selesai_at
                ? Carbon::parse($maintenance->selesai_at)
                : null;

            // Perawatan aktif tanpa waktu selesai dianggap
            // masih memblokir seluruh jadwal berikutnya.
            $bertabrakan = $maintenanceSelesai === null
                ? (
                    $selesai === null
                    || $selesai->gt($maintenanceMulai)
                )
                : (
                    $selesai === null
                    || (
                        $mulai->lt($maintenanceSelesai)
                        && $selesai->gt($maintenanceMulai)
                    )
                );

            if ($bertabrakan) {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'Kendaraan sudah memiliki jadwal perawatan lain yang bertabrakan.',
                ]);
            }
        }
    }

    /**
     * Mengubah status perawatan.
     */
    public function updateStatus(Request $request, VehicleMaintenance $maintenance)
    {
        $validated = $request->validate([
            'status' => 'required|in:berlangsung,selesai,dibatalkan',
        ]);

        $statusBaru = $validated['status'];

        if ($maintenance->status === VehicleMaintenance::STATUS_SELESAI
            || $maintenance->status === VehicleMaintenance::STATUS_DIBATALKAN) {
            return back()->withErrors([
                'status' => 'Perawatan yang sudah selesai atau dibatalkan tidak dapat diubah lagi.',
            ]);
        }

        if (
            $statusBaru === VehicleMaintenance::STATUS_SELESAI
            && $maintenance->status !== VehicleMaintenance::STATUS_BERLANGSUNG
        ) {
            return back()->withErrors([
                'status' => 'Perawatan harus berstatus berlangsung sebelum dapat diselesaikan.',
            ]);
        }

        $maintenance->update([
            'status' => $statusBaru,
        ]);

        return back()->with(
            'success',
            'Status perawatan berhasil diperbarui.'
        );
    }
}
