<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengelolaan Perawatan Kendaraan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Tambah Perawatan --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Tambah Jadwal Perawatan
                </h3>

                <form action="{{ route('admin.maintenances.store') }}"
                      method="POST"
                      class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kendaraan
                            </label>

                            <select name="vehicle_id"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Pilih kendaraan</option>

                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}"
                                        @selected(old('vehicle_id') == $vehicle->id)>
                                        {{ $vehicle->jenis_kendaraan }}
                                        - {{ $vehicle->no_polisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jenis Perawatan
                            </label>

                            <input type="text"
                                   name="jenis_perawatan"
                                   value="{{ old('jenis_perawatan') }}"
                                   placeholder="Contoh: Service rutin, ganti oli"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tipe Perawatan
                            </label>

                            <select name="tipe_perawatan"
                                    id="tipe_perawatan"
                                    required
                                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="terjadwal"
                                    @selected(old('tipe_perawatan', 'terjadwal') === 'terjadwal')>
                                    Perawatan Terjadwal
                                </option>

                                <option value="mendadak"
                                    @selected(old('tipe_perawatan') === 'mendadak')>
                                    Perawatan Mendadak
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Mulai Perawatan
                            </label>

                            <input type="datetime-local"
                                   name="mulai_at"
                                   value="{{ old('mulai_at') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div id="selesai-field">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Perkiraan Selesai
                            </label>

                            <input type="datetime-local"
                                   name="selesai_at"
                                   id="selesai_at"
                                   value="{{ old('selesai_at') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                            <p class="text-xs text-gray-500 mt-1">
                                Wajib diisi untuk perawatan terjadwal. Untuk perawatan mendadak boleh dikosongkan.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Keterangan
                            </label>

                            <textarea name="keterangan"
                                      rows="3"
                                      placeholder="Tambahkan detail perawatan kendaraan..."
                                      class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-lg">
                            Simpan Perawatan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Perawatan --}}
            <div class="bg-white shadow-sm rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Daftar Jadwal dan Riwayat Perawatan
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Kendaraan
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Jenis Perawatan
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Tipe
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Mulai
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Perkiraan Selesai
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                    Dicatat Oleh
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($maintenances as $maintenance)
                                <tr>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-medium text-gray-800">
                                            {{ $maintenance->vehicle->jenis_kendaraan ?? '-' }}
                                        </div>
                                        <div class="text-gray-500">
                                            {{ $maintenance->vehicle->no_polisi ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $maintenance->jenis_perawatan }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        {{ ucfirst($maintenance->tipe_perawatan) }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $maintenance->mulai_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $maintenance->selesai_at
                                            ? $maintenance->selesai_at->format('d-m-Y H:i')
                                            : 'Belum ditentukan' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $statusColors = [
                                                'dijadwalkan' => 'bg-blue-100 text-blue-800',
                                                'berlangsung' => 'bg-yellow-100 text-yellow-800',
                                                'selesai' => 'bg-green-100 text-green-800',
                                                'dibatalkan' => 'bg-gray-100 text-gray-800',
                                            ];
                                        @endphp

                                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusColors[$maintenance->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($maintenance->status) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ $maintenance->creator->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        @if (in_array($maintenance->status, ['dijadwalkan', 'berlangsung']))
                                            <div class="flex flex-col gap-2">

                                                @if ($maintenance->status === 'dijadwalkan')
                                                    <form action="{{ route('admin.maintenances.status', $maintenance) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="status"
                                                               value="berlangsung">

                                                        <button type="submit"
                                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                            Mulai Perawatan
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($maintenance->status === 'berlangsung')
                                                    <form action="{{ route('admin.maintenances.status', $maintenance) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Apakah perawatan kendaraan sudah benar-benar selesai?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <input type="hidden"
                                                               name="status"
                                                               value="selesai">

                                                        <button type="submit"
                                                                class="text-green-600 hover:text-green-800 text-sm font-medium">
                                                            Selesaikan
                                                        </button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('admin.maintenances.status', $maintenance) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Batalkan jadwal perawatan ini?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden"
                                                           name="status"
                                                           value="dibatalkan">

                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs">
                                                Tidak ada aksi
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data perawatan kendaraan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $maintenances->links() }}
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tipe = document.getElementById('tipe_perawatan');
            const selesaiField = document.getElementById('selesai-field');
            const selesaiInput = document.getElementById('selesai_at');

            function updateSelesaiField() {
                const mendadak = tipe.value === 'mendadak';

                selesaiInput.required = !mendadak;
                selesaiField.classList.toggle('opacity-50', mendadak);

                if (mendadak) {
                    selesaiInput.value = '';
                }
            }

            tipe.addEventListener('change', updateSelesaiField);
            updateSelesaiField();
        });
    </script>
</x-app-layout>
