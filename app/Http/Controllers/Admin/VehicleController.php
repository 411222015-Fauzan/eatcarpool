<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string|max:255',
            'no_polisi' => 'required|string|max:20|unique:vehicles,no_polisi',
            'tipe_nopol' => 'required|in:ganjil,genap',
            'kapasitas' => 'required|integer|min:1|max:50',
            'kilometer_terakhir' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,perawatan,nonaktif',
        ]);

        $validated['no_polisi'] = strtoupper($validated['no_polisi']);

        Vehicle::create($validated);

        return back()->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string|max:255',
            'no_polisi' => 'required|string|max:20|unique:vehicles,no_polisi,' . $vehicle->id,
            'tipe_nopol' => 'required|in:ganjil,genap',
            'kapasitas' => 'required|integer|min:1|max:50',
            'kilometer_terakhir' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,perawatan,nonaktif',
        ]);

        $validated['no_polisi'] = strtoupper($validated['no_polisi']);

        $vehicle->update($validated);

        return back()->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->bookings()->exists()) {
            return back()->with('error', 'Kendaraan tidak bisa dihapus karena memiliki riwayat peminjaman. Ubah status menjadi Nonaktif.');
        }

        $vehicle->delete();
        return back()->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
