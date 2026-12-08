<x-layouts.owner>
    <div class="p-6 space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Kelola Penyewa</h1>
                <p class="text-sm text-slate-500">Daftarkan akun penyewa baru, ubah informasi, atau kelola status akses penyewa.</p>
            </div>
            <button type="button" onclick="openCreateTenantModal()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow-md transition-all duration-150 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>Tambah Penyewa Baru</span>
            </button>
        </div>

        <!-- Validation Error Alert -->
        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm space-y-1">
                <div class="flex items-center gap-2 font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc list-inside pl-6 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Data Penyewa -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="font-semibold text-slate-800">Daftar Akun Penyewa</h2>

                <div class="flex items-center gap-3">
                    <form action="{{ route('owner.tenants.index') }}" method="GET" class="flex items-center gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama / email / HP..."
                               class="px-3.5 py-1.5 border border-slate-300 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                            Cari
                        </button>
                    </form>
                    <span class="text-xs text-slate-500 whitespace-nowrap">
                        Total: {{ $tenants->total() }} Penyewa
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                            <th class="px-6 py-3.5">Nama & Email</th>
                            <th class="px-6 py-3.5">Kontak & Alamat</th>
                            <th class="px-6 py-3.5">Kamar Aktif</th>
                            <th class="px-6 py-3.5">Status Akun</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @forelse ($tenants as $tenant)
                            @php
                                $activeOccupancy = $tenant->occupancies->first();
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Nama & Email -->
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $tenant->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $tenant->email }}</div>
                                </td>

                                <!-- Kontak & Alamat -->
                                <td class="px-6 py-4">
                                    <div class="text-xs font-medium text-slate-700">{{ $tenant->phone ?? '-' }}</div>
                                    <div class="text-xs text-slate-400 max-w-xs truncate" title="{{ $tenant->address }}">
                                        {{ $tenant->address ?: 'Belum ada alamat' }}
                                    </div>
                                </td>

                                <!-- Kamar Aktif -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($activeOccupancy && $activeOccupancy->room)
                                        <span class="px-2.5 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-lg border border-indigo-100">
                                            Kamar {{ $activeOccupancy->room->room_number }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Belum menempati kamar</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($tenant->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                    <button type="button"
                                            onclick="openEditTenantModal(this)"
                                            data-action="{{ route('owner.tenants.update', $tenant->id) }}"
                                            data-name="{{ $tenant->name }}"
                                            data-email="{{ $tenant->email }}"
                                            data-phone="{{ $tenant->phone ?? '' }}"
                                            data-address="{{ $tenant->address ?? '' }}"
                                            data-status="{{ $tenant->status }}"
                                            class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors cursor-pointer">
                                        Edit
                                    </button>

                                    <form action="{{ route('owner.tenants.destroy', $tenant->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun penyewa {{ $tenant->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-800 transition-colors cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <p class="text-sm font-medium">Belum ada data penyewa yang terdaftar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($tenants->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $tenants->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah Penyewa -->
    <div id="createTenantModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                <h3 class="font-bold text-slate-800 text-lg">Tambah Penyewa Baru</h3>
                <button type="button" onclick="closeCreateTenantModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('owner.tenants.store') }}" method="POST" class="flex flex-col overflow-hidden">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Andi Wijaya"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="penyewa@email.com"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon / WA</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Awal</label>
                            <input type="password" name="password" placeholder="Minimal 8 karakter"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Status Akun</label>
                            <select name="status" class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Asal (Opsional)</label>
                        <textarea name="address" rows="2" placeholder="Alamat lengkap sesuai KTP..."
                                  class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('address') }}</textarea>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50 shrink-0">
                    <button type="button" onclick="closeCreateTenantModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 rounded-xl cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm cursor-pointer">
                        Simpan Penyewa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Penyewa -->
    <div id="editTenantModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                <h3 class="font-bold text-slate-800 text-lg">Edit Data Penyewa</h3>
                <button type="button" onclick="closeEditTenantModal()" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="editTenantForm" action="" method="POST" class="flex flex-col overflow-hidden">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-4 overflow-y-auto">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="edit-tenant-name"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                            <input type="email" name="email" id="edit-tenant-email"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon / WA</label>
                            <input type="text" name="phone" id="edit-tenant-phone"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
                            <input type="password" name="password" id="edit-tenant-password" placeholder="Kosongkan jika tidak diubah"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Status Akun</label>
                            <select name="status" id="edit-tenant-status"
                                    class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Asal (Opsional)</label>
                        <textarea name="address" id="edit-tenant-address" rows="2"
                                  class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50 shrink-0">
                    <button type="button" onclick="closeEditTenantModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 rounded-xl cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateTenantModal() {
            document.getElementById('createTenantModal').classList.remove('hidden');
        }

        function closeCreateTenantModal() {
            document.getElementById('createTenantModal').classList.add('hidden');
        }

        function openEditTenantModal(button) {
            const form = document.getElementById('editTenantForm');
            form.action = button.dataset.action;

            document.getElementById('edit-tenant-name').value = button.dataset.name || '';
            document.getElementById('edit-tenant-email').value = button.dataset.email || '';
            document.getElementById('edit-tenant-phone').value = button.dataset.phone || '';
            document.getElementById('edit-tenant-address').value = button.dataset.address || '';
            document.getElementById('edit-tenant-status').value = button.dataset.status || 'active';
            document.getElementById('edit-tenant-password').value = '';

            document.getElementById('editTenantModal').classList.remove('hidden');
        }

        function closeEditTenantModal() {
            document.getElementById('editTenantModal').classList.add('hidden');
        }
    </script>
</x-layouts.owner>