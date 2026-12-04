
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-indigo-600 font-semibold">EATCARPOOL MANAGEMENT</p>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Dashboard Super Admin
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Selamat datang, {{ Auth::user()->name }}. Berikut ringkasan sistem.
            </p>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-indigo-700 to-blue-600 rounded-2xl p-6 md:p-8 text-white shadow-lg">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-indigo-100 text-sm">Administrator Sistem</p>
                        <h3 class="text-2xl md:text-3xl font-bold mt-1">
                            Selamat datang, {{ Auth::user()->name }}!
                        </h3>
                        <p class="text-indigo-100 mt-2 text-sm">
                            Pantau aktivitas dan data peminjaman kendaraan perusahaan melalui dashboard ini.
                        </p>
                    </div>

                    <div class="bg-white/10 rounded-xl p-4">
                        <p class="text-xs text-indigo-100">Tanggal hari ini</p>
                        <p class="text-lg font-semibold">
                            {{ now()->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <div class="p-3 bg-blue-100 rounded-xl">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m8-7a4 4 0 11-8 0 4 4 0 018 0zm6 3a4 4 0 10-8 0"/>
                            </svg>
                        </div>
                        <span class="text-xs text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Pengguna</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">Total Pengguna</p>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">
                        {{ number_format($totalUsers) }}
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <div class="p-3 bg-indigo-100 rounded-xl">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l2-5h14l2 5M5 13h14l1 7H4l1-7zm3 0v-2m8 2v-2M7 20v1m10-1v1"/>
                            </svg>
                        </div>
                        <span class="text-xs text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">Armada</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">Total Kendaraan</p>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">
                        {{ number_format($totalVehicles) }}
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <div class="p-3 bg-emerald-100 rounded-xl">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 18l2 2 4-4M8 12a4 4 0 100-8 4 4 0 000 8zm-6 9v-1a6 6 0 0112 0v1H2z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Pengemudi</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">Total Driver</p>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">
                        {{ number_format($totalDrivers) }}
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center">
                        <div class="p-3 bg-amber-100 rounded-xl">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6m-7 4h8m-9 4h10m-9 4h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Transaksi</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-4">Total Peminjaman</p>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">
                        {{ number_format($totalBookings) }}
                    </h3>
                </div>

            </div>

            <!-- Pending Information -->
            <div class="bg-white dark:bg-gray-800 rounded-xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4">
                <div class="p-3 bg-orange-100 rounded-xl">
                    <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pengajuan Menunggu Persetujuan</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">
                        {{ number_format($pendingBookings) }}
                        <span class="text-sm font-normal text-gray-500">pengajuan</span>
                    </p>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="p-5 md:p-6 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                            Pengajuan Peminjaman Terbaru
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Enam pengajuan terakhir yang tercatat dalam sistem.
                        </p>
                    </div>
                    <span class="text-xs bg-indigo-50 text-indigo-700 px-3 py-2 rounded-lg">
                        Data terbaru
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-200">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Kode Booking</th>
                                <th class="px-5 py-3 text-left font-semibold">Peminjam</th>
                                <th class="px-5 py-3 text-left font-semibold">Kendaraan</th>
                                <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                                <th class="px-5 py-3 text-left font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-gray-700 dark:text-gray-200">
                            @forelse ($recentBookings as $booking)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="px-5 py-4 font-semibold">
                                        {{ $booking->kode_booking }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div>{{ $booking->user?->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $booking->user?->dept_divisi ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $booking->vehicle?->jenis_kendaraan ?? '-' }}
                                        <div class="text-xs text-gray-500">
                                            {{ $booking->vehicle?->no_polisi ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $booking->tanggal_pelaksanaan?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                        Belum ada pengajuan peminjaman kendaraan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Admin Information -->
            <div class="bg-indigo-50 dark:bg-indigo-950/30 border border-indigo-100 dark:border-indigo-900 rounded-xl p-5">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8h.01M11 12h1v4h1m-1-13a9 9 0 100 18 9 9 0 000-18z"/>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-indigo-900 dark:text-indigo-200">
                            Panel Administrator
                        </h4>
                        <p class="text-sm text-indigo-800 dark:text-indigo-300 mt-1">
                            Dashboard ini menampilkan ringkasan seluruh pengguna, kendaraan, driver, dan transaksi peminjaman.
                            Fitur pengelolaan akun dan pengaturan role akan tersedia melalui menu Manajemen Pengguna pada tahap berikutnya.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
