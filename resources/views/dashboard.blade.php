<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Dashboard Peminjaman Kendaraan Dinas ({{ Auth::user()->getRoleNames()->first() }})
            </h2>
            <a href="{{ route('bookings.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                + Ajukan Peminjaman Mobil
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Ringkasan Ketersediaan Hari Ini -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Total Unit Aktif</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalVehicles }} Unit</div>
                </div>
                <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Kendaraan Tersedia Hari Ini</div>
                    <div class="text-2xl font-bold text-green-600">{{ $availableToday }} Unit Kosong</div>
                </div>
                <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
                    <div class="text-sm text-gray-500">Supir Tersedia Saat Ini</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $availableDrivers }} Supir</div>
                </div>
            </div>

            <!-- Tabel Daftar Pengajuan -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Daftar Pengajuan Peminjaman (FRM-HC-019)</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Peminjam / Divisi</th>
                                <th class="px-4 py-3 text-left">Kendaraan</th>
                                <th class="px-4 py-3 text-left">Jadwal Pakai</th>
                                <th class="px-4 py-3 text-left">Tujuan</th>
                                <th class="px-4 py-3 text-left">Supir</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-gray-200">
                            @forelse ($bookings as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium">{{ $item->kode_booking }}</td>
                                    <td class="px-4 py-3">
                                        <div>{{ $item->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->user->dept_divisi ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div>{{ $item->vehicle->jenis_kendaraan }}</div>
                                        <div class="text-xs font-semibold text-indigo-600">{{ $item->vehicle->no_polisi }} ({{ strtoupper($item->vehicle->tipe_nopol) }})</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div>{{ $item->tanggal_pelaksanaan->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->waktu_mulai }} - {{ $item->waktu_selesai }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $item->tujuan }}</td>
                                    <td class="px-4 py-3">{{ $item->butuh_supir ? 'Ya' : 'Tidak (Lepas Kunci)' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                            {{ str_replace('_', ' ', strtoupper($item->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                    @if (
                                        Auth::id() === $item->user_id &&
                                        in_array($item->status, [
                                            'menunggu_atasan',
                                            'menunggu_manager',
                                            'disetujui',
                                        ])
                                    )
                                        <form action="{{ route('bookings.cancel', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengajuan ini?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs rounded-md">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada data pengajuan peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
