<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Form Pengajuan Peminjaman Kendaraan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Formulir peminjaman kendaraan dinas (FRM-HC-019)
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
                class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-md hover:bg-gray-700 text-center">
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi error --}}
            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-100 border border-red-300 text-red-800 rounded-md">
                    <p class="font-semibold mb-2">Pengajuan belum dapat diproses:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Informasi booking yang bentrok --}}
            @if (session('booking_conflict'))
                @php
                    $conflict = session('booking_conflict');
                @endphp

                <div class="mb-5 p-4 bg-yellow-100 border border-yellow-400 text-yellow-900 rounded-md">
                    <h3 class="font-bold mb-2">Kendaraan sudah dipesan pengguna lain</h3>
                    <p class="text-sm mb-3">
                        Silakan hubungi pemohon pertama jika pengajuan kendaraan ini bersifat mendesak.
                    </p>

                    <div class="text-sm space-y-1">
                        <p><strong>Nama:</strong> {{ $conflict['nama'] }}</p>
                        <p><strong>Jabatan:</strong> {{ $conflict['jabatan'] }}</p>
                        <p><strong>Divisi:</strong> {{ $conflict['divisi'] }}</p>
                        <p><strong>No. HP:</strong> {{ $conflict['no_hp'] }}</p>
                        <p><strong>Tanggal:</strong> {{ $conflict['tanggal'] }}</p>
                        <p><strong>Waktu:</strong> {{ $conflict['waktu_mulai'] }} - {{ $conflict['waktu_selesai'] }}</p>
                        <p><strong>Kode booking:</strong> {{ $conflict['kode_booking'] }}</p>
                    </div>
                </div>
            @endif

            {{-- Informasi perawatan --}}
            @if (session('maintenance_conflict'))
                @php
                    $maintenance = session('maintenance_conflict');
                @endphp

                <div class="mb-5 p-4 bg-orange-100 border border-orange-300 text-orange-900 rounded-md">
                    <h3 class="font-bold mb-2">Kendaraan sedang dalam perawatan</h3>
                    <div class="text-sm space-y-1">
                        <p><strong>Jenis perawatan:</strong> {{ $maintenance['jenis_perawatan'] }}</p>
                        <p><strong>Mulai:</strong> {{ $maintenance['mulai_at'] }}</p>
                        <p><strong>Perkiraan selesai:</strong> {{ $maintenance['selesai_at'] }}</p>
                        <p><strong>Status:</strong> {{ strtoupper($maintenance['status']) }}</p>
                    </div>
                    <p class="text-sm mt-3">
                        Silakan pilih kendaraan lain atau hubungi Admin GA.
                    </p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Data Pengajuan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Lengkapi seluruh informasi peminjaman kendaraan dinas.
                    </p>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                    @csrf

                    {{-- Informasi pemohon --}}
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-md">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100 mb-3">
                            Informasi Pemohon
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Nama pemohon</p>
                                <p class="font-medium text-gray-800 dark:text-gray-100">
                                    {{ Auth::user()->name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">NIK</p>
                                <p class="font-medium text-gray-800 dark:text-gray-100">
                                    {{ Auth::user()->nik ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Jabatan</p>
                                <p class="font-medium text-gray-800 dark:text-gray-100">
                                    {{ Auth::user()->jabatan ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Divisi</p>
                                <p class="font-medium text-gray-800 dark:text-gray-100">
                                    {{ Auth::user()->dept_divisi ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Jadwal peminjaman --}}
                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                            Jadwal Peminjaman
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="tanggal_pelaksanaan"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Tanggal Pelaksanaan
                                </label>
                                <input type="date"
                                    id="tanggal_pelaksanaan"
                                    name="tanggal_pelaksanaan"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('tanggal_pelaksanaan', $tanggal) }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="waktu_mulai"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Waktu Mulai
                                </label>
                                <input type="time"
                                    id="waktu_mulai"
                                    name="waktu_mulai"
                                    value="{{ old('waktu_mulai') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="waktu_selesai"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Waktu Selesai
                                </label>
                                <input type="time"
                                    id="waktu_selesai"
                                    name="waktu_selesai"
                                    value="{{ old('waktu_selesai') }}"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </div>
                        </div>
                    </div>

                    {{-- Kendaraan --}}
                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                            Kendaraan yang Dibutuhkan
                        </h4>

                        <div class="space-y-4">
                            <div>
                                <label for="vehicle_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Pilih Kendaraan
                                </label>

                                <select name="vehicle_id"
                                    id="vehicle_id"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                                    <option value="">-- Pilih Kendaraan --</option>

                                    @forelse ($availableVehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}"
                                            @selected(old('vehicle_id') == $vehicle->id)>
                                            {{ $vehicle->jenis_kendaraan }}
                                            - {{ $vehicle->no_polisi }}
                                            ({{ strtoupper($vehicle->tipe_nopol) }})
                                            - Kapasitas {{ $vehicle->kapasitas }} orang
                                        </option>
                                    @empty
                                        <option value="" disabled>
                                            Tidak ada kendaraan tersedia pada tanggal ini
                                        </option>
                                    @endforelse
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Daftar ini merupakan penyaringan awal berdasarkan tanggal.
                                    Ketersediaan akhir akan diperiksa kembali berdasarkan jam peminjaman.
                                </p>
                            </div>

                            <div>
                                <label for="permintaan_nopol"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Permintaan Nomor Polisi
                                </label>

                                <select name="permintaan_nopol"
                                    id="permintaan_nopol"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="bebas" @selected(old('permintaan_nopol', 'bebas') == 'bebas')>
                                        Bebas
                                    </option>
                                    <option value="ganjil" @selected(old('permintaan_nopol') == 'ganjil')>
                                        Ganjil
                                    </option>
                                    <option value="genap" @selected(old('permintaan_nopol') == 'genap')>
                                        Genap
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Detail kebutuhan --}}
                    <div>
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">
                            Detail Kebutuhan
                        </h4>

                        <div class="space-y-4">
                            <div>
                                <label for="kebutuhan_peminjaman"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Kebutuhan Peminjaman
                                </label>

                                <textarea name="kebutuhan_peminjaman"
                                    id="kebutuhan_peminjaman"
                                    rows="3"
                                    maxlength="1000"
                                    required
                                    placeholder="Contoh: Kunjungan kerja, kegiatan operasional, atau keperluan dinas lainnya."
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('kebutuhan_peminjaman') }}</textarea>
                            </div>

                            <div>
                                <label for="tujuan"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Tujuan Perjalanan
                                </label>

                                <input type="text"
                                    name="tujuan"
                                    id="tujuan"
                                    maxlength="255"
                                    value="{{ old('tujuan') }}"
                                    required
                                    placeholder="Contoh: Kantor Cabang Jakarta"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="butuh_supir"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Apakah Membutuhkan Supir?
                                </label>

                                <select name="butuh_supir"
                                    id="butuh_supir"
                                    required
                                    class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="0" @selected(old('butuh_supir', '0') == '0')>
                                        Tidak - Lepas Kunci
                                    </option>
                                    <option value="1" @selected(old('butuh_supir') == '1')>
                                        Ya - Membutuhkan Supir
                                    </option>
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Ketersediaan supir akan diperiksa pada proses pengelolaan pengajuan.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('dashboard') }}"
                            class="px-5 py-2.5 text-center rounded-md border border-gray-300 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-5 py-2.5 rounded-md bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
