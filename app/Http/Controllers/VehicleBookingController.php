<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\VehicleMaintenance;
use Carbon\Carbon;

class VehicleBookingController extends Controller
{
    public function dashboard()
    {
    $user = Auth::user();

    // Dashboard khusus Super Admin
    if ($user->hasRole('super_admin')) {
        $totalUsers = User::count();
        $totalVehicles = Vehicle::count();
        $totalDrivers = Driver::count();
        $totalBookings = VehicleBooking::count();

        $pendingBookings = VehicleBooking::whereIn('status', [
            'menunggu_atasan',
            'menunggu_manager',
        ])->count();

        $recentBookings = VehicleBooking::with([
            'user',
            'vehicle',
        ])->latest()->take(6)->get();

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'totalVehicles',
            'totalDrivers',
            'totalBookings',
            'pendingBookings',
            'recentBookings'
        ));
    }

    // Dashboard pengguna biasa tetap seperti sebelumnya
    $query = VehicleBooking::with([
        'user',
        'vehicle',
        'driver',
    ])->latest();

    if ($user->hasRole('user_divisi')) {
        $query->where('user_id', $user->id);
    }

    $bookings = $query->get();

    $today = now()->toDateString();

    $totalVehicles = Vehicle::where('status', 'tersedia')->count();
    $availableToday = Vehicle::availableOnDate($today)->count();
    $availableDrivers = Driver::where('status', 'tersedia')->count();

    return view('dashboard', compact(
        'bookings',
        'totalVehicles',
        'availableToday',
        'availableDrivers'
    ));
    }

    public function create(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->toDateString());
        $availableVehicles = Vehicle::availableOnDate($tanggal)->get();
        $availableDriversCount = Driver::where('status', 'tersedia')->count();

        return view('bookings.create', compact('tanggal', 'availableVehicles', 'availableDriversCount'));
    }

    /**
     * API JSON untuk memuat ulang daftar kendaraan kosong saat user mengganti tanggal di form
     */
    public function availableVehicles(Request $request)
    {
        $tanggal = $request->validate([
            'tanggal' => 'required|date',
        ])['tanggal'];

        $vehicles = Vehicle::availableOnDate($tanggal)
            ->get(['id', 'jenis_kendaraan', 'no_polisi', 'tipe_nopol', 'kapasitas']);

        return response()->json($vehicles);
    }

    
public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal_pelaksanaan' => 'required|date|after_or_equal:today',
        'waktu_mulai' => 'required',
        'waktu_selesai' => 'required|after:waktu_mulai',
        'kebutuhan_peminjaman' => 'required|string|max:1000',
        'tujuan' => 'required|string|max:255',
        'butuh_supir' => 'required|boolean',
        'permintaan_nopol' => 'required|in:ganjil,genap,bebas',
        'vehicle_id' => 'required|exists:vehicles,id',
    ]);

    /*
     * Kunci data kendaraan selama proses pengecekan dan penyimpanan.
     * Ini membantu mencegah dua pengguna memesan kendaraan yang sama
     * secara bersamaan.
     */
    $result = DB::transaction(function () use ($validated) {

        $vehicle = Vehicle::whereKey($validated['vehicle_id'])
            ->lockForUpdate()
            ->first();

        if (!$vehicle || $vehicle->status !== 'tersedia') {
            return ['unavailable' => true];
        }

        /*
         * Cek apakah ada booking pada kendaraan dan tanggal yang sama
         * dengan rentang waktu yang bertabrakan.
         *
         * Kondisi bentrok:
         * Booking lama mulai sebelum booking baru selesai,
         * dan booking lama selesai setelah booking baru dimulai.
         */
        $conflict = VehicleBooking::with('user')
            ->where('vehicle_id', $vehicle->id)
            ->whereDate('tanggal_pelaksanaan', $validated['tanggal_pelaksanaan'])
            ->whereIn('status', [
                'menunggu_atasan',
                'menunggu_manager',
                'disetujui',
                'sedang_digunakan',
            ])
            ->where('waktu_mulai', '<', $validated['waktu_selesai'])
            ->where('waktu_selesai', '>', $validated['waktu_mulai'])
            ->orderBy('created_at', 'asc')
            ->first();

        
        // Jika kendaraan sudah dipesan pengguna lain
        if ($conflict) {
            return [
                'conflict' => [
                    'nama' => $conflict->user->name ?? '-',
                    'jabatan' => $conflict->user->jabatan ?? '-',
                    'divisi' => $conflict->user->dept_divisi ?? '-',
                    'no_hp' => $conflict->user->no_hp ?? '-',
                    'tanggal' => $conflict->tanggal_pelaksanaan->format('d-m-Y'),
                    'waktu_mulai' => $conflict->waktu_mulai,
                    'waktu_selesai' => $conflict->waktu_selesai,
                    'kode_booking' => $conflict->kode_booking,
                ],
            ];
        }

        // Membuat rentang waktu pengajuan booking
        $bookingMulai = Carbon::parse(
            $validated['tanggal_pelaksanaan'] . ' ' . $validated['waktu_mulai']
        );

        $bookingSelesai = Carbon::parse(
            $validated['tanggal_pelaksanaan'] . ' ' . $validated['waktu_selesai']
        );

        // Memeriksa apakah kendaraan sedang dalam jadwal perawatan
        $maintenanceConflict = VehicleMaintenance::where(
                'vehicle_id',
                $vehicle->id
            )
            ->whereIn('status', [
                VehicleMaintenance::STATUS_DIJADWALKAN,
                VehicleMaintenance::STATUS_BERLANGSUNG,
            ])
            ->where('mulai_at', '<', $bookingSelesai)
            ->where(function ($query) use ($bookingMulai) {
                $query->whereNull('selesai_at')
                    ->orWhere('selesai_at', '>', $bookingMulai);
            })
            ->orderBy('mulai_at')
            ->first();

        if ($maintenanceConflict) {
            return [
                'maintenance_conflict' => [
                    'jenis_perawatan' => $maintenanceConflict->jenis_perawatan,
                    'mulai_at' => $maintenanceConflict->mulai_at->format('d-m-Y H:i'),
                    'selesai_at' => $maintenanceConflict->selesai_at
                        ? $maintenanceConflict->selesai_at->format('d-m-Y H:i')
                        : 'Belum ditentukan',
                    'status' => $maintenanceConflict->status,
                ],
            ];
        }


        // Generate kode booking
        $prefix = 'REQ-' . now()->format('Ymd') . '-';
        $countToday = VehicleBooking::whereDate('created_at', today())->count() + 1;
        $kodeBooking = $prefix . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        $booking = VehicleBooking::create([
            'no_dokumen' => 'FRM-HC-019',
            'kode_booking' => $kodeBooking,
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
            'tanggal_pengajuan' => now()->toDateString(),
            'kebutuhan_peminjaman' => $validated['kebutuhan_peminjaman'],
            'tujuan' => $validated['tujuan'],
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'],
            'butuh_supir' => $validated['butuh_supir'],
            'permintaan_nopol' => $validated['permintaan_nopol'],
            'status' => 'menunggu_atasan',
        ]);

        return [
            'booking' => $booking,
            'kode_booking' => $kodeBooking,
        ];
    });

    // Kendaraan tidak tersedia
    if (isset($result['unavailable'])) {
        return back()
            ->withInput()
            ->withErrors([
                'vehicle_id' => 'Kendaraan ini sedang tidak tersedia. Silakan pilih kendaraan lain.',
            ]);
    }

    // Kendaraan sudah dipesan pengguna lain
    if (isset($result['conflict'])) {
        return back()
            ->withInput()
            ->with('booking_conflict', $result['conflict'])
            ->withErrors([
                'vehicle_id' => 'Pengajuan ditolak. Kendaraan sudah dipesan oleh pengguna lain pada jadwal tersebut.',
            ]);
    }

    // Kendaraan sedang dalam jadwal perawatan
    if (isset($result['maintenance_conflict'])) {
        $maintenance = $result['maintenance_conflict'];

        return back()
            ->withInput()
            ->with('maintenance_conflict', $maintenance)
            ->withErrors([
                'vehicle_id' => 'Pengajuan ditolak. Kendaraan sedang dalam jadwal perawatan.',
            ]);
    }

    return redirect()
        ->route('dashboard')
        ->with('success', 'Pengajuan peminjaman kendaraan (' . $result['kode_booking'] . ') berhasil dikirim!');
}

    public function cancel(VehicleBooking $booking)
    {
    // Pastikan pengajuan merupakan milik pengguna yang login.
    if ($booking->user_id !== Auth::id()) {
        abort(403, 'Kamu tidak memiliki akses untuk membatalkan pengajuan ini.');
    }

    $result = DB::transaction(function () use ($booking) {

        // Kunci data booking agar tidak terjadi perubahan bersamaan.
        $booking = VehicleBooking::whereKey($booking->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Status yang boleh dibatalkan.
        $allowedStatuses = [
            'menunggu_atasan',
            'menunggu_manager',
            'disetujui',
        ];

        if (!in_array($booking->status, $allowedStatuses)) {
            return false;
        }

        $booking->update([
            'status' => 'dibatalkan',
        ]);

        return true;
    });

    if (!$result) {
        return back()->withErrors([
            'cancel' => 'Pengajuan tidak dapat dibatalkan karena statusnya sudah berubah atau kendaraan sedang digunakan.',
        ]);
    }

    return redirect()
        ->route('dashboard')
        ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
}
    public function show(VehicleBooking $booking)
    {
        $booking->load(['user', 'vehicle', 'driver', 'atasan', 'manager']);
        return view('bookings.show', compact('booking'));
    }
}
