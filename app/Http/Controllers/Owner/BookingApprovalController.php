<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Occupancy;
use App\Models\Room;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class BookingApprovalController extends Controller
{
    public function index()
    {
        $pendingBookings = Occupancy::with(['user', 'room'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('pendingBookings'));
    }

    public function approve(Occupancy $occupancy): RedirectResponse
    {
        return DB::transaction(function () use ($occupancy) {
            $lockedOccupancy = Occupancy::lockForUpdate()->findOrFail($occupancy->id);

            if ($lockedOccupancy->status !== 'pending') {
                return back()->with('error', 'Pengajuan booking ini sudah diproses sebelumnya.');
            }

            $room = Room::lockForUpdate()->find($lockedOccupancy->room_id);

            if (! $room || $room->status !== 'available') {
                return back()->with('error', 'Kamar ini sudah tidak tersedia.');
            }

            $lockedOccupancy->update(['status' => 'active']);
            $room->update(['status' => 'occupied']);

            // Tolak otomatis pengajuan pending lain untuk kamar yang sama
            Occupancy::where('room_id', $room->id)
                ->where('id', '!=', $lockedOccupancy->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            ActivityLogger::log('Menyetujui pengajuan booking', $lockedOccupancy, [
                'room_number' => $room->room_number,
                'user_id' => $lockedOccupancy->user_id,
            ]);

            return back()->with('success', 'Pengajuan booking disetujui! Kamar resmi bertanda Terisi.');
        });
    }

    public function reject(Occupancy $occupancy): RedirectResponse
    {
        if ($occupancy->status !== 'pending') {
            return back()->with('error', 'Pengajuan booking ini sudah diproses sebelumnya.');
        }

        $occupancy->update(['status' => 'rejected']);

        ActivityLogger::log('Menolak pengajuan booking', $occupancy, [
            'room_id' => $occupancy->room_id,
            'user_id' => $occupancy->user_id,
        ]);

        return back()->with('success', 'Pengajuan booking telah ditolak.');
    }
}