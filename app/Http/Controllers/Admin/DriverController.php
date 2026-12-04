<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::latest()->get();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'no_sim' => 'nullable|string|max:50',
            'status' => 'required|in:tersedia,bertugas,libur',
        ]);

        Driver::create($validated);

        return back()->with('success', 'Data supir berhasil ditambahkan.');
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'no_sim' => 'nullable|string|max:50',
            'status' => 'required|in:tersedia,bertugas,libur',
        ]);

        $driver->update($validated);

        return back()->with('success', 'Status & data supir berhasil diperbarui.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return back()->with('success', 'Data supir berhasil dihapus.');
    }
}
