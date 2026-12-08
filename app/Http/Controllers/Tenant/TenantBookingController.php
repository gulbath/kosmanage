<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Occupancy;
use App\Models\Room;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantBookingController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'available')
    ->orderByRaw('LENGTH(room_number) ASC')
    ->orderBy('room_number', 'asc')
    ->get();

        return view('tenant.rooms.index', compact('rooms'));
    }

    public function store(Request $request, Room $room): RedirectResponse
    {
        $user = $request->user();

        return DB::transaction(function () use ($user, $room) {
            $existingOccupancy = Occupancy::where('user_id', $user->id)
                ->whereIn('status', ['active', 'pending'])
                ->exists();

            if ($existingOccupancy) {
                return back()->with('error', 'Anda masih memiliki hunian aktif atau pengajuan booking yang sedang diproses.');
            }

            $lockedRoom = Room::lockForUpdate()->findOrFail($room->id);

            if ($lockedRoom->status !== 'available') {
                return back()->with('error', 'Maaf, kamar ini sudah tidak tersedia.');
            }

            $occupancy = Occupancy::create([
                'user_id' => $user->id,
                'room_id' => $lockedRoom->id,
                'agreed_price' => $lockedRoom->price,
                'start_date' => now()->toDateString(),
                'status' => 'pending',
            ]);

            ActivityLogger::log('Mengajukan booking kamar', $occupancy, [
                'room_number' => $lockedRoom->room_number,
            ]);

            return redirect()->route('tenant.dashboard')
                ->with('success', 'Pengajuan booking kamar berhasil dikirim! Menunggu konfirmasi dari Pemilik Kos.');
        });
    }
}