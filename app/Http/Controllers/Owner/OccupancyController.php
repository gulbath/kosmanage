<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreOccupancyRequest;
use App\Models\Occupancy;
use App\Models\Room;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OccupancyController extends Controller
{
    public function index()
    {
        $occupancies = Occupancy::with(['room', 'user'])->latest()->get();
        $rooms = Room::where('status', 'available')->get();
        $tenants = User::where('role', 'tenant')->where('status', 'active')->get();

        return view('owner.tenants.index', compact('occupancies', 'rooms', 'tenants'));
    }

    public function store(StoreOccupancyRequest $request): RedirectResponse
    {
        return DB::transaction(function () use ($request) {
            $room = Room::lockForUpdate()->findOrFail($request->room_id);

            if ($room->status !== 'available') {
                return back()->withErrors(['room_id' => 'Kamar ini sedang tidak tersedia untuk disewa.']);
            }

            $occupancy = Occupancy::create([
                'room_id' => $room->id,
                'user_id' => $request->user_id,
                'agreed_price' => $request->agreed_price,
                'start_date' => $request->start_date,
                'status' => 'active',
            ]);

            $room->update(['status' => 'occupied']);

            // Tolak pengajuan pending lain untuk kamar yang baru ditempati
            Occupancy::where('room_id', $room->id)
                ->where('id', '!=', $occupancy->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            ActivityLogger::log('Menempatkan penyewa di kamar', $occupancy, [
                'room_number' => $room->room_number,
                'user_id' => $occupancy->user_id,
            ]);

            return redirect()->route('owner.rooms.index')->with('success', 'Penyewa berhasil ditempatkan di kamar.');
        });
    }

    public function checkout(Occupancy $occupancy): RedirectResponse
    {
        if ($occupancy->status !== 'active') {
            return back()->with('error', 'Hanya hunian aktif yang dapat diakhiri.');
        }

        return DB::transaction(function () use ($occupancy) {
            $occupancy->update([
                'status' => 'finished',
                'end_date' => now()->toDateString(),
            ]);

            if ($occupancy->room) {
                $occupancy->room->update(['status' => 'available']);
            }

            ActivityLogger::log('Mengakhiri masa sewa (checkout)', $occupancy, [
                'room_id' => $occupancy->room_id,
                'user_id' => $occupancy->user_id,
            ]);

            return back()->with('success', 'Masa sewa telah diakhiri dan kamar kembali kosong.');
        });
    }
}