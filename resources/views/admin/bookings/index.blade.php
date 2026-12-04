<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Form Peminjaman Mobil Inventaris Kantor (No. Dok: FRM-HC-019)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-6">
                @if ($errors->any())
                    <div class="p-4 bg-red-100 text-red-800 rounded-md text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Bagian 1: Identitas Karyawan yang Meminjam (Otomatis dari Akun Login) -->
                <div class="border-b pb-4 dark:border-gray-700">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 mb-3">1. Karyawan yang Meminjam</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <label class="block text-xs text-gray-500">Nama</label>
                            <input type="text" value="{{ Auth::user()->name }}" readonly class="mt-1 w-full bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">NIK</label>
                            <input type="text" value="{{ Auth::user()->nik ?? '-' }}" readonly class="mt-1 w-full bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Jabatan</label>
                            <input type="text" value="{{ Auth::user()->jabatan ?? '-' }}" readonly class="mt-1 w-full bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Dept / Divisi</label>
                            <input type="text" value="{{ Auth::user()->dept_divisi ?? '-' }}" readonly class="mt-1 w-full bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Tanggal Pengajuan</label>
                            <input type="text" value="{{ now()->format('d/m/Y') }}" readonly class="mt-1 w-full bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border-gray-300 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Kebutuhan Peminjaman & Pilihan Kendaraan Tersedia -->
                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200">2. Kebutuhan Peminjaman & Pilih Unit Kosong</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Tanggal Pelaksanaan *</label>
                            <input type="date" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', $tanggal) }}" min="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Waktu Mulai *</label>
                            <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', '08:00') }}" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Waktu Selesai *</label>
                            <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', '17:00') }}" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Pilihan Kendaraan Tersedia Saat Ini *</label>
                        <select id="vehicle_id" name="vehicle_id" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                            @forelse ($availableVehicles as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->jenis_kendaraan }} — {{ $v->no_polisi }} (Nopol {{ strtoupper($v->tipe_nopol) }})
                                </option>
                            @empty
                                <option value="" disabled selected>-- Kendaraan Kosong / Tidak Tersedia pada Tanggal Ini --</option>
                            @endforelse
                        </select>
                        <p id="vehicle-helper" class="mt-1 text-xs text-gray-500">
                            Menampilkan unit yang belum dibooking pada tanggal pelaksanaan yang dipilih.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Membutuhkan Supir? * (Tersedia saat ini: {{ $availableDriversCount }} supir)</label>
                            <select name="butuh_supir" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                                <option value="0">Tidak (Lepas Kunci)</option>
                                <option value="1">Ya (Membutuhkan Supir)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Permintaan Nopol Ganjil / Genap *</label>
                            <select name="permintaan_nopol" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                                <option value="bebas">Bebas (Ganjil / Genap)</option>
                                <option value="ganjil">Ganjil</option>
                                <option value="genap">Genap</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Tujuan *</label>
                        <input type="text" name="tujuan" value="{{ old('tujuan') }}" placeholder="Contoh: Kantor Cabang Sudirman / Outlet Bekasi" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300">Kebutuhan Peminjaman *</label>
                        <textarea name="kebutuhan_peminjaman" rows="3" placeholder="Jelaskan keperluan dinas..." required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">{{ old('kebutuhan_peminjaman') }}</textarea>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                            Kirim Pengajuan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Otomatis Cek Kendaraan Kosong Saat Tanggal Pelaksanaan Diubah -->
    <script>
        document.getElementById('tanggal_pelaksanaan').addEventListener('change', function () {
            const tanggal = this.value;
            const select = document.getElementById('vehicle_id');
            select.innerHTML = '<option value="">Memuat ketersediaan unit...</option>';

            fetch(`{{ route('api.available-vehicles') }}?tanggal=${tanggal}`)
                .then(res => res.json())
                .then(data => {
                    select.innerHTML = '';
                    if (data.length === 0) {
                        select.innerHTML = '<option value="" disabled selected>-- Kendaraan Kosong / Semua Unit Sudah Dibooking pada Tanggal Ini --</option>';
                    } else {
                        data.forEach(v => {
                            const opt = document.createElement('option');
                            opt.value = v.id;
                            opt.textContent = `${v.jenis_kendaraan} — ${v.no_polisi} (Nopol ${v.tipe_nopol.toUpperCase()})`;
                            select.appendChild(opt);
                        });
                    }
                });
        });
    </script>
</x-app-layout>
