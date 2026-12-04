<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-indigo-600">EATCARPOOL MANAGEMENT</p>
                <h2 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola akun dan hak akses pengguna sistem.</p>
            </div>

            <a href="{{ route('admin.superadmin.users.create') }}"
               class="inline-flex justify-center items-center px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-semibold text-sm">
                + Tambah Pengguna
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
                    <p class="font-semibold">Terdapat kesalahan:</p>
                    <ul class="list-disc ml-5 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl p-5 shadow-sm border">
                    <p class="text-sm text-gray-500">Total Akun</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $users->total() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border">
                    <p class="text-sm text-gray-500">Halaman Saat Ini</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $users->currentPage() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border">
                    <p class="text-sm text-gray-500">Jumlah Data Per Halaman</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $users->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="p-5 border-b flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">Daftar Akun Pengguna</h3>
                        <p class="text-sm text-gray-500">Cari berdasarkan nama, email, NIK, atau divisi.</p>
                    </div>

                    <form action="{{ route('admin.superadmin.users.index') }}" method="GET"
                          class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari pengguna..."
                               class="w-full sm:w-64 rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-700">
                            Cari
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-3 text-left">Pengguna</th>
                                <th class="px-5 py-3 text-left">NIK</th>
                                <th class="px-5 py-3 text-left">Jabatan / Divisi</th>
                                <th class="px-5 py-3 text-left">Role</th>
                                <th class="px-5 py-3 text-left">No. HP</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </td>

                                    <td class="px-5 py-4">{{ $user->nik ?? '-' }}</td>

                                    <td class="px-5 py-4">
                                        <p>{{ $user->jabatan ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->dept_divisi ?? '-' }}</p>
                                    </td>

                                    <td class="px-5 py-4">
                                        @foreach($user->getRoleNames() as $role)
                                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
                                                {{ $role === 'super_admin' ? 'bg-purple-100 text-purple-700' : 'bg-indigo-50 text-indigo-700' }}">
                                                {{ str_replace('_', ' ', ucfirst($role)) }}
                                            </span>
                                        @endforeach

                                        @if($user->getRoleNames()->isEmpty())
                                            <span class="text-gray-400">Belum ada role</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">{{ $user->no_hp ?? '-' }}</td>

                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        @if(!$user->hasRole('super_admin'))
                                            <a href="{{ route('admin.superadmin.users.edit', $user) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.superadmin.users.destroy', $user) }}"
                                                  method="POST" class="inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="ml-3 text-red-600 hover:text-red-800 font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">Akun dilindungi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                        Tidak ada pengguna yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
