<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantBillController extends Controller
{
    public function index()
    {
        $bills = Bill::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('tenant.bills.index', compact('bills'));
    }

    public function show(Bill $bill)
    {
        if ($bill->user_id !== Auth::id()) {
            abort(403);
        }

        $bill->load(['payments', 'occupancy.room']);

        return view('tenant.bills.show', compact('bill'));
    }

    public function confirmPayment(Request $request, Bill $bill): RedirectResponse
    {
        if ($bill->user_id !== Auth::id()) {
            abort(403);
        }

        if (! in_array($bill->status, ['unpaid', 'overdue'], true)) {
            return back()->with('error', 'Tagihan ini sedang menunggu verifikasi atau sudah lunas.');
        }

        $validated = $request->validate([
            'proof_file' => ['required', 'file', 'mimes:jpeg,png,jpg', 'max:2048'],
            'amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $bill, $validated) {
            $proofPath = $request->file('proof_file')->store('proofs', 'public');

            $payment = Payment::create([
                'bill_id' => $bill->id,
                'user_id' => Auth::id(),
                'payment_method' => 'transfer',
                'payment_date' => now(),
                'amount' => $validated['amount'] ?? $bill->amount,
                'proof_file' => $proofPath,
                'status' => 'pending',
            ]);

            $bill->update(['status' => 'pending']);

            ActivityLogger::log('Mengunggah bukti pembayaran', $payment, [
                'bill_number' => $bill->bill_number,
                'amount' => $payment->amount,
            ]);
        });

        return redirect()->route('tenant.bills.show', $bill->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi dari pemilik kos.');
    }
}