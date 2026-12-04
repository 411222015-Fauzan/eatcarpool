<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kelola Data & Ketersediaan Supir (Admin General Affairs)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif

            <!-- Form Tambah Supir -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Tambah Supir Dinas</h3>
                <form action="{{ route('admin.drivers.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Nama Supir</label>
                        <input type="text" name="nama" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">No. HP / WA</label>
                        <input type="text" name="no_hp" class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">No. SIM</label>
                        <input type="text" name="no_sim" class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Status Ketersediaan</label>
                        <select name="status" required class="mt-1 w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
                            <option value="tersedia">Tersedia</option>
                            <option value="bertugas">Bertugas</option>
                            <option value="libur">Libur / Izin</option>
                        </select>
                    </div>
                    <div class="md:col-span-4 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                            Simpan Supir
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Supir & Ubah Status Cepat -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama Supir</th>
                            <th class="px-4 py-3 text-left">No. HP</th>
                            <th class="px-4 py-3 text-left">No. SIM</th>
                            <th class="px-4 py-3 text-left">Status Ketersediaan</th>
                            <th class="px-4 py-3 text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-gray-200">
                        @foreach ($drivers as $driver)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $driver->nama }}</td>
                                <td class="px-4 py-3">{{ $driver->no_hp ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $driver->no_sim ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.drivers.update', $driver) }}" method="POST" class="flex items-center gap-2">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="nama" value="{{ $driver->nama }}">
                                        <input type="hidden" name="no_hp" value="{{ $driver->no_hp }}">
                                        <input type="hidden" name="no_sim" value="{{ $driver->no_sim }}">
                                        <select name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-xs">
                                            <option value="tersedia" {{ $driver->status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                            <option value="bertugas" {{ $driver->status === 'bertugas' ? 'selected' : '' }}>Bertugas</option>
                                            <option value="libur" {{ $driver->status === 'libur' ? 'selected' : '' }}>Libur</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" onsubmit="return confirm('Hapus supir ini?')">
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
