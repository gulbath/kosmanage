<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Occupancy;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'tenant')
            ->with(['occupancies' => function ($q) {
                $q->where('status', 'active')->with('room');
            }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $tenants = $query->latest()->paginate(10)->withQueryString();

        return view('owner.tenants.index', compact('tenants'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->whereNull('deleted_at')],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8'],
            'status' => ['nullable', 'in:active,inactive'],
        ], [
            'email.unique' => 'Alamat email sudah terdaftar oleh pengguna lain.',
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
        ]);

        $tenant = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'password' => $validated['password'], // Di-hash otomatis oleh cast model User
            'role' => 'tenant',
            'status' => $validated['status'] ?? 'active',
            'email_verified_at' => now(),
        ]);

        ActivityLogger::log('Mendaftarkan penyewa baru', $tenant, [
            'name' => $tenant->name,
            'email' => $tenant->email,
        ]);

        return redirect()->route('owner.tenants.index')
            ->with('success', 'Akun penyewa berhasil didaftarkan.');
    }

    public function update(Request $request, User $tenant): RedirectResponse
    {
        if ($tenant->role !== 'tenant') {
            abort(403, 'Hanya akun penyewa yang dapat diubah di halaman ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($tenant->id)->whereNull('deleted_at'),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'password.min' => 'Kata sandi baru minimal harus 8 karakter.',
        ]);

        $tenant->name = $validated['name'];
        $tenant->email = $validated['email'];
        $tenant->phone = $validated['phone'];
        $tenant->address = $validated['address'] ?? null;
        $tenant->status = $validated['status'];

        if (! empty($validated['password'])) {
            $tenant->password = $validated['password'];
        }

        $tenant->save();

        ActivityLogger::log('Memperbarui data penyewa', $tenant, [
            'name' => $tenant->name,
            'email' => $tenant->email,
            'status' => $tenant->status,
        ]);

        return redirect()->route('owner.tenants.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(User $tenant): RedirectResponse
    {
        if ($tenant->role !== 'tenant') {
            abort(403, 'Hanya akun penyewa yang dapat dihapus di halaman ini.');
        }

        $hasActiveOccupancy = Occupancy::where('user_id', $tenant->id)
            ->where('status', 'active')
            ->exists();

        if ($hasActiveOccupancy) {
            return back()->withErrors([
                'error' => 'Penyewa tidak dapat dihapus karena masih memiliki kamar aktif. Lakukan checkout terlebih dahulu.',
            ]);
        }

        $tenantName = $tenant->name;
        $tenant->delete();

        ActivityLogger::log('Menghapus akun penyewa', $tenant, ['name' => $tenantName]);

        return redirect()->route('owner.tenants.index')
            ->with('success', 'Akun penyewa berhasil dihapus.');
    }
}