<x-layouts.owner>
    <div class="p-6 space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Manajemen Kamar</h1>
                <p class="text-sm text-slate-500">Kelola unit kamar, foto, harga sewa, dan status ketersediaan.</p>
            </div>
            <button type="button" onclick="openCreateRoomModal()"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-150">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Tambah Kamar Baru
            </button>
        </div>

        <!-- Flash Alert -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm space-y-1">
                <div class="flex items-center gap-2 font-semibold">
                    <span class="material-symbols-outlined text-rose-600">error</span>
                    <span>Terjadi kesalahan pada pengisian form:</span>
                </div>
                <ul class="list-disc list-inside pl-6 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Data Kamar -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-800">Daftar Unit Kamar</h2>
                <span class="text-xs text-slate-500">
                    Total: {{ method_exists($rooms, 'total') ? $rooms->total() : count($rooms) }} Unit
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                            <th class="px-6 py-3.5">Kamar & Foto</th>
                            <th class="px-6 py-3.5">Harga Sewa / Bulan</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        @forelse ($rooms as $room)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Foto & Nomor Kamar -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        @if ($room->photo_url)
                                            <a href="{{ $room->photo_url }}" target="_blank" title="Lihat foto ukuran penuh"
                                               class="block rounded-lg overflow-hidden border border-slate-200 bg-slate-100 shrink-0"
                                               style="width: 64px; height: 48px;">
                                                <img src="{{ $room->photo_url }}" alt="Kamar {{ $room->room_number }}"
                                                     class="w-full h-full object-cover hover:opacity-90 transition-opacity"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            </a>
                                        @else
                                            <div class="rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0"
                                                 style="width: 64px; height: 48px;">
                                                <span class="material-symbols-outlined text-[22px]">photo_camera</span>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-slate-900">Kamar {{ $room->room_number }}</div>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="text-xs text-slate-600 font-medium">{{ $room->type }}</span>
                                                @if ($room->type_info)
                                                    <span class="px-1.5 py-0.5 text-[10px] font-semibold bg-indigo-50 text-indigo-700 rounded border border-indigo-100">
                                                        {{ $room->type_info['tier'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Harga Sewa -->
                                <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($room->status === 'occupied')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Terisi
                                        </span>
                                    @elseif ($room->status === 'maintenance')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Perbaikan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Tersedia
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                    <button type="button"
                                            onclick="openEditRoomModal(this)"
                                            data-action="{{ route('owner.rooms.update', $room->id) }}"
                                            data-room-number="{{ $room->room_number }}"
                                            data-type="{{ $room->type }}"
                                            data-price="{{ $room->price }}"
                                            data-status="{{ $room->status }}"
                                            data-photo-url="{{ $room->photo_url ?? '' }}"
                                            class="text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                        Edit
                                    </button>

                                    @if (isset($room->currentOccupancy) && $room->currentOccupancy)
                                        <form action="{{ route('owner.occupancies.checkout', $room->currentOccupancy->id) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi checkout untuk kamar ini?')">
                                            @csrf
                                            <button type="submit" class="text-xs font-medium text-amber-600 hover:text-amber-800 transition-colors">
                                                Checkout
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('owner.rooms.destroy', $room->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-800 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-[48px] text-slate-300">meeting_room</span>
                                        <p class="text-sm font-medium">Belum ada unit kamar yang didaftarkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($rooms, 'hasPages') && $rooms->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $rooms->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah Kamar Baru -->
    <div id="createRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                <h3 class="font-bold text-slate-800 text-lg">Tambah Kamar Baru</h3>
                <button type="button" onclick="closeCreateRoomModal()" class="text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('owner.rooms.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col overflow-hidden">
                @csrf
                <input type="hidden" name="status" value="available">

                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Kamar</label>
                            <input type="text" name="room_number" value="{{ old('room_number') }}" placeholder="Contoh: 101, A-02"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kamar</label>
                            <select name="type" id="create-room-type"
                                    onchange="handleRoomTypeChange('create')"
                                    class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="" disabled {{ old('type') ? '' : 'selected' }}>-- Pilih Tipe Kamar --</option>
                                @foreach ($roomTypes as $typeName => $typeData)
                                    <option value="{{ $typeName }}" {{ old('type') === $typeName ? 'selected' : '' }}>
                                        {{ $typeName }} ({{ $typeData['tier'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Preview Info Tipe Kamar -->
                    <div id="create-type-info" class="hidden p-3.5 bg-indigo-50/70 border border-indigo-100 rounded-xl space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span id="create-type-title" class="text-xs font-bold text-indigo-900"></span>
                            <span id="create-type-tier" class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-600 text-white rounded-full"></span>
                        </div>
                        <p id="create-type-desc" class="text-xs text-slate-600 leading-relaxed"></p>
                        <ul id="create-type-facilities" class="grid grid-cols-2 gap-1 text-xs text-slate-700 pt-1"></ul>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga Sewa Bulanan (Rp)</label>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" placeholder="1500000"
                               class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Kamar (Opsional)</label>
                        <input type="file" name="photo" id="create-photo-input" accept="image/jpeg,image/png,image/webp"
                               onchange="previewPhoto(this, 'create-photo-preview', 'create-photo-wrapper')"
                               class="block w-full text-sm text-slate-600 border border-slate-300 rounded-xl cursor-pointer file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="text-xs text-slate-400 mt-1">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

                        <div id="create-photo-wrapper" class="hidden mt-3 p-2 bg-slate-100 rounded-xl border border-slate-200 flex items-center justify-center overflow-hidden">
                            <img id="create-photo-preview" src="" alt="Preview Foto Kamar"
                                 class="rounded-lg"
                                 style="max-height: 210px; max-width: 100%; width: auto; height: auto; object-fit: contain;">
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50 shrink-0">
                    <button type="button" onclick="closeCreateRoomModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm">
                        Simpan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kamar -->
    <div id="editRoomModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                <h3 class="font-bold text-slate-800 text-lg">Edit Data Kamar</h3>
                <button type="button" onclick="closeEditRoomModal()" class="text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="editRoomForm" action="" method="POST" enctype="multipart/form-data" class="flex flex-col overflow-hidden">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-4 overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Kamar</label>
                            <input type="text" name="room_number" id="edit-room-number"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kamar</label>
                            <select name="type" id="edit-room-type"
                                    onchange="handleRoomTypeChange('edit')"
                                    class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="" disabled>-- Pilih Tipe Kamar --</option>
                                @foreach ($roomTypes as $typeName => $typeData)
                                    <option value="{{ $typeName }}">
                                        {{ $typeName }} ({{ $typeData['tier'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Preview Info Tipe Kamar -->
                    <div id="edit-type-info" class="hidden p-3.5 bg-indigo-50/70 border border-indigo-100 rounded-xl space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span id="edit-type-title" class="text-xs font-bold text-indigo-900"></span>
                            <span id="edit-type-tier" class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-600 text-white rounded-full"></span>
                        </div>
                        <p id="edit-type-desc" class="text-xs text-slate-600 leading-relaxed"></p>
                        <ul id="edit-type-facilities" class="grid grid-cols-2 gap-1 text-xs text-slate-700 pt-1"></ul>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Harga Sewa Bulanan (Rp)</label>
                            <input type="number" name="price" id="edit-room-price" min="0"
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Status Kamar</label>
                            <select name="status" id="edit-room-status"
                                    class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="available">Tersedia</option>
                                <option value="occupied">Terisi</option>
                                <option value="maintenance">Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto Kamar (Opsional)</label>
                        <input type="file" name="photo" id="edit-photo-input" accept="image/jpeg,image/png,image/webp"
                               onchange="previewPhoto(this, 'edit-photo-preview', 'edit-photo-wrapper')"
                               class="block w-full text-sm text-slate-600 border border-slate-300 rounded-xl cursor-pointer file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <p class="text-xs text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti foto saat ini.</p>

                        <div id="edit-photo-wrapper" class="hidden mt-3 p-2 bg-slate-100 rounded-xl border border-slate-200 flex items-center justify-center overflow-hidden">
                            <img id="edit-photo-preview" src="" alt="Preview Foto Kamar"
                                 class="rounded-lg"
                                 style="max-height: 210px; max-width: 100%; width: auto; height: auto; object-fit: contain;">
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50 shrink-0">
                    <button type="button" onclick="closeEditRoomModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800 rounded-xl">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const ROOM_TYPES = @json($roomTypes);

        function handleRoomTypeChange(mode) {
            const select = document.getElementById(`${mode}-room-type`);
            const infoBox = document.getElementById(`${mode}-type-info`);
            const titleEl = document.getElementById(`${mode}-type-title`);
            const tierEl = document.getElementById(`${mode}-type-tier`);
            const descEl = document.getElementById(`${mode}-type-desc`);
            const listEl = document.getElementById(`${mode}-type-facilities`);

            const selectedType = select.value;
            const preset = ROOM_TYPES[selectedType];

            if (!preset) {
                infoBox.classList.add('hidden');
                return;
            }

            titleEl.textContent = selectedType;
            tierEl.textContent = preset.tier;
            descEl.textContent = preset.description;
            listEl.innerHTML = preset.facilities
                .map(item => `<li class="flex items-center gap-1.5"><span class="text-indigo-600">•</span><span>${item}</span></li>`)
                .join('');
            infoBox.classList.remove('hidden');
        }

        function openCreateRoomModal() {
            document.getElementById('createRoomModal').classList.remove('hidden');
            handleRoomTypeChange('create');
        }

        function closeCreateRoomModal() {
            document.getElementById('createRoomModal').classList.add('hidden');
        }

        function openEditRoomModal(button) {
            const form = document.getElementById('editRoomForm');
            form.action = button.dataset.action;

            document.getElementById('edit-room-number').value = button.dataset.roomNumber || '';
            document.getElementById('edit-room-price').value = button.dataset.price || '';
            document.getElementById('edit-room-status').value = button.dataset.status || 'available';
            document.getElementById('edit-photo-input').value = '';

            const typeSelect = document.getElementById('edit-room-type');
            const currentType = button.dataset.type || '';
            typeSelect.value = ROOM_TYPES[currentType] ? currentType : '';
            handleRoomTypeChange('edit');

            const wrapper = document.getElementById('edit-photo-wrapper');
            const preview = document.getElementById('edit-photo-preview');
            if (button.dataset.photoUrl) {
                preview.src = button.dataset.photoUrl;
                wrapper.classList.remove('hidden');
            } else {
                preview.src = '';
                wrapper.classList.add('hidden');
            }

            document.getElementById('editRoomModal').classList.remove('hidden');
        }

        function closeEditRoomModal() {
            document.getElementById('editRoomModal').classList.add('hidden');
        }

        function previewPhoto(input, previewId, wrapperId) {
            const preview = document.getElementById(previewId);
            const wrapper = document.getElementById(wrapperId);
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                wrapper.classList.remove('hidden');
            }
        }
    </script>
</x-layouts.owner>