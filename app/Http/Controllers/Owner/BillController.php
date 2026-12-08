<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Occupancy;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BillController extends Controller
{
    public function index()
    {
        $bills = Bill::with(['occupancy.room', 'user'])
            ->latest()
            ->get();

        $occupancies = Occupancy::with(['user', 'room'])
            ->where('status', 'active')
            ->get();

        return view('owner.bills.index', compact('bills', 'occupancies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'occupancy_id' => ['required', 'exists:occupancies,id'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'period_month' => ['nullable', 'integer', 'between:1,12'],
            'period_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'due_date' => ['required', 'date'],
        ]);

        $occupancy = Occupancy::findOrFail($validated['occupancy_id']);
        $dueDate = Carbon::parse($validated['due_date']);

        do {
            $billNumber = 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Bill::withTrashed()->where('bill_number', $billNumber)->exists());

        $bill = Bill::create([
            'bill_number' => $billNumber,
            'occupancy_id' => $occupancy->id,
            'user_id' => $occupancy->user_id,
            'period_month' => $validated['period_month'] ?? $dueDate->month,
            'period_year' => $validated['period_year'] ?? $dueDate->year,
            'amount' => $validated['amount'] ?? $occupancy->agreed_price,
            'due_date' => $dueDate->toDateString(),
            'status' => 'unpaid',
        ]);

        ActivityLogger::log('Menerbitkan tagihan baru', $bill, [
            'bill_number' => $bill->bill_number,
            'amount' => $bill->amount,
        ]);

        return redirect()->route('owner.bills.index')
            ->with('success', 'Tagihan sewa baru berhasil diterbitkan!');
    }

    public function destroy(Bill $bill): RedirectResponse
    {
        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan yang sudah lunas tidak dapat dihapus.');
        }

        $billNumber = $bill->bill_number;
        $bill->delete();

        ActivityLogger::log('Menghapus tagihan', $bill, ['bill_number' => $billNumber]);

        return redirect()->route('owner.bills.index')
            ->with('success', 'Tagihan berhasil dihapus!');
    }
}