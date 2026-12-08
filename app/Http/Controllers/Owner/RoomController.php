<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('currentOccupancy.tenant');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('room_number', 'like', '%'.$request->search.'%');
        }

        $rooms = $query
    ->orderByRaw('LENGTH(room_number) ASC')
    ->orderBy('room_number', 'asc')
    ->paginate(10)
    ->withQueryString();
        $roomTypes = Room::TYPES;

        return view('owner.rooms.index', compact('rooms', 'roomTypes'));
    }

    public function show(Room $room)
    {
        $room->load(['currentOccupancy.user', 'occupancies.user']);

        if (request()->expectsJson()) {
            return response()->json($room);
        }

        return redirect()->route('owner.rooms.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms', 'room_number')->whereNull('deleted_at')],
            'type' => ['required', 'string', Rule::in(array_keys(Room::TYPES))],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $typePreset = Room::TYPES[$validated['type']];

        $validated['status'] = ! empty($validated['status'])
            ? $validated['status']
            : 'available';
        $validated['description'] = ! empty($validated['description'])
            ? $validated['description']
            : $typePreset['description'];
        $validated['facilities'] = ! empty($validated['facilities'])
            ? $validated['facilities']
            : implode(', ', $typePreset['facilities']);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room = Room::create($validated);

        ActivityLogger::log('Menambahkan kamar baru', $room, [
            'room_number' => $room->room_number,
            'type' => $room->type,
            'price' => $room->price,
        ]);

        return redirect()->route('owner.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')->ignore($room->id)->whereNull('deleted_at'),
            ], 
            'room_number.unique' => 'Nomor kamar sudah digunakan oleh unit lain.',
            'type' => ['required', 'string', Rule::in(array_keys(Room::TYPES))],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string'],
            'facilities' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($validated['status'] !== 'occupied' && $room->currentOccupancy()->exists()) {
            return back()->withErrors([
                'status' => 'Status kamar tidak dapat diubah selama masih ada penyewa aktif.',
            ]);
        }

        $typePreset = Room::TYPES[$validated['type']];

        $validated['description'] = ! empty($validated['description'])
            ? $validated['description']
            : $typePreset['description'];
        $validated['facilities'] = ! empty($validated['facilities'])
            ? $validated['facilities']
            : implode(', ', $typePreset['facilities']);

        if ($request->hasFile('photo')) {
            if ($room->photo && Storage::disk('public')->exists($room->photo)) {
                Storage::disk('public')->delete($room->photo);
            }
            $validated['photo'] = $request->file('photo')->store('rooms', 'public');
        }

        $room->update($validated);

        ActivityLogger::log('Memperbarui data kamar', $room, [
            'room_number' => $room->room_number,
            'type' => $room->type,
            'price' => $room->price,
            'status' => $room->status,
        ]);

        return redirect()->route('owner.rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->status === 'occupied' || $room->currentOccupancy()->exists()) {
            return back()->withErrors(['error' => 'Kamar tidak dapat dihapus karena sedang terisi oleh penyewa aktif.']);
        }

        $roomNumber = $room->room_number;
        $room->delete();

        ActivityLogger::log('Menghapus kamar', $room, ['room_number' => $roomNumber]);

        return redirect()->route('owner.rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}