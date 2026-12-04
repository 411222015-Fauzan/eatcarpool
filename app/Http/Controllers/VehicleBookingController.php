<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\VehicleBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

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

        // Validasi ulang di sisi server untuk mencegah bentrok jadwal (double booking)
        $isStillAvailable = Vehicle::availableOnDate($validated['tanggal_pelaksanaan'])
            ->where('id', $validated['vehicle_id'])
            ->exists();

        if (! $isStillAvailable) {
            return back()
                ->withInput()
                ->withErrors(['vehicle_id' => 'Maaf, kendaraan yang dipilih baru saja dibooking untuk tanggal tersebut atau sedang kosong. Silakan pilih unit lain.']);
        }

        // Generate Kode Booking unik
        $prefix = 'REQ-' . now()->format('Ymd') . '-';
        $countToday = VehicleBooking::whereDate('created_at', today())->count() + 1;
        $kodeBooking = $prefix . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        VehicleBooking::create([
            'no_dokumen' => 'FRM-HC-019',
            'kode_booking' => $kodeBooking,
            'user_id' => Auth::id(),
            'vehicle_id' => $validated['vehicle_id'],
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

        return redirect()->route('dashboard')->with('success', 'Pengajuan peminjaman kendaraan (' . $kodeBooking . ') berhasil dikirim!');
    }

    public function show(VehicleBooking $booking)
    {
        $booking->load(['user', 'vehicle', 'driver', 'atasan', 'manager']);
        return view('bookings.show', compact('booking'));
    }
}
