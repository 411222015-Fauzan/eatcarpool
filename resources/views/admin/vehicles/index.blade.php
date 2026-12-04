<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Master Data Kendaraan (Admin General Affairs)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <!-- Form Tambah Kendaraan -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Tambah Jenis & Nomor Polisi Kendaraan</h3>
                <form action="{{ route('admin.vehicles.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Jenis / Merk Kendaraan</label>
                        <input type="text" name="jenis_kendaraan" placeholder="Contoh: Toyota Avanza" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Nomor Polisi</label>
                        <input type="text" name="no_polisi" placeholder="B 1234 XYZ" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Nopol Ganjil/Genap</label>
                        <select name="tipe_nopol" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                            <option value="ganjil">Ganjil</option>
                            <option value="genap">Genap</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">KM Terakhir</label>
                        <input type="number" name="kilometer_terakhir" value="0" min="0" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Status Unit</label>
                        <select name="status" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                            <option value="tersedia">Tersedia</option>
                            <option value="perawatan">Perawatan</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <input type="hidden" name="kapasitas" value="7">
                    <div class="md:col-span-6 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                            Simpan Kendaraan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Kendaraan -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left">Jenis Kendaraan</th>
                            <th class="px-4 py-3 text-left">No. Polisi</th>
                            <th class="px-4 py-3 text-left">Ganjil/Genap</th>
                            <th class="px-4 py-3 text-left">KM Terakhir</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-gray-200">
                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $vehicle->jenis_kendaraan }}</td>
                                <td class="px-4 py-3 font-bold">{{ $vehicle->no_polisi }}</td>
                                <td class="px-4 py-3 uppercase">{{ $vehicle->tipe_nopol }}</td>
                                <td class="px-4 py-3">{{ number_format($vehicle->kilometer_terakhir) }} km</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $vehicle->status === 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ strtoupper($vehicle->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
