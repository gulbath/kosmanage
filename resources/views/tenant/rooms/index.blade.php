<x-layouts.tenant>
    <div class="p-6 max-w-7xl mx-auto space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200/80">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pilih & Pesan Kamar Kos</h1>
                <p class="text-sm text-slate-500 mt-1">Pilih unit kamar yang paling sesuai dengan kebutuhan dan kenyamanan Anda.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-xl text-xs font-semibold self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ $rooms->count() }} Kamar Tersedia</span>
            </div>
        </div>

        <!-- Error Flash Alert -->
        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Grid Daftar Kamar -->
        @if ($rooms->isNotEmpty())
            <div class="grid gap-6" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 1.5rem;">
                @foreach ($rooms as $room)
                    <div class="group bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                           <!-- Foto Kamar (Menyesuaikan ukuran asli tanpa terpotong) -->
<div class="relative w-full bg-slate-100 overflow-hidden flex items-center justify-center" style="height: 240px;">
    @if ($room->photo_url)
        <!-- Latar Blur Halus agar Bingkai Tetap Estetik -->
        <img src="{{ $room->photo_url }}" alt="" aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover scale-110 blur-md opacity-35"
             style="width: 100%; height: 100%; object-fit: cover; filter: blur(12px); transform: scale(1.1); opacity: 0.35;">

        <!-- Foto Utama Utuh & Proporsional -->
        <a href="{{ $room->photo_url }}" target="_blank" title="Klik untuk melihat ukuran penuh"
           class="relative z-10 flex items-center justify-center w-full h-full p-2">
            <img src="{{ $room->photo_url }}" alt="Kamar {{ $room->room_number }}"
                 class="max-w-full max-h-full rounded-lg shadow-sm group-hover:scale-[1.03] transition-transform duration-300"
                 style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
        </a>
    @else
        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 bg-gradient-to-br from-slate-100 to-slate-200">
            <span class="material-symbols-outlined text-[42px] text-slate-300">bed</span>
            <span class="text-xs mt-1">Foto kamar belum tersedia</span>
        </div>
    @endif

    <!-- Badge Kategori (Kiri Atas) -->
    @if ($room->type_info)
        <span class="absolute top-3 left-3 z-20 px-2.5 py-1 text-[11px] font-semibold bg-slate-900/75 backdrop-blur-sm text-white rounded-lg shadow-sm">
            {{ $room->type_info['tier'] }}
        </span>
    @endif

    <!-- Badge Status (Kanan Atas) -->
    <span class="absolute top-3 right-3 z-20 inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold bg-emerald-50/95 backdrop-blur-sm text-emerald-700 rounded-full border border-emerald-200 shadow-sm">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
        Tersedia
    </span>
</div>

                            <!-- Detail Kamar -->
                            <div class="p-5 space-y-3">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-snug">Kamar {{ $room->room_number }}</h3>
                                    <p class="text-xs text-indigo-600 font-semibold mt-0.5">{{ $room->type ?? 'Standard Room' }}</p>
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $room->description ?? ($room->type_info['description'] ?? 'Kamar nyaman siap huni.') }}
                                </p>

                                @if (count($room->facilities_list) > 0)
                                    <div class="flex flex-wrap gap-1.5 pt-1">
                                        @foreach ($room->facilities_list as $facility)
                                            <span class="px-2.5 py-1 text-[11px] font-medium bg-slate-100 text-slate-600 rounded-lg border border-slate-200/80">
                                                {{ $facility }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Harga & Tombol Pesan -->
                        <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/60 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold tracking-wider">Harga Sewa</span>
                                <div class="flex items-baseline gap-0.5">
                                    <span class="text-base font-bold text-slate-900">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-500">/bln</span>
                                </div>
                            </div>
                            <form action="{{ route('tenant.rooms.book', $room->id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin memesan Kamar {{ $room->room_number }}?')">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white text-xs font-semibold rounded-xl transition-all shadow-sm hover:shadow cursor-pointer whitespace-nowrap">
                                    Pesan Kamar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-14 text-center rounded-2xl border border-slate-200 text-slate-400">
                <span class="material-symbols-outlined text-[48px] text-slate-300 mb-2">meeting_room</span>
                <p class="text-sm font-medium text-slate-600">Saat ini belum ada kamar yang tersedia untuk dipesan.</p>
                <p class="text-xs text-slate-400 mt-1">Silakan cek kembali nanti atau hubungi pengelola kos.</p>
            </div>
        @endif
    </div>
</x-layouts.tenant>