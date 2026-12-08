<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\PaymentVerification;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentVerificationController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['bill.occupancy.room', 'user', 'latestVerification'])
            ->latest()
            ->get();

        return view('owner.payments.index', compact('payments'));
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        return $this->processVerification($payment, $validated['status'], $validated['remarks'] ?? null);
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        return $this->processVerification($payment, 'approved', $request->input('remarks'));
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        return $this->processVerification($payment, 'rejected', $request->input('remarks'));
    }

    public function storeCash(Request $request, Bill $bill): RedirectResponse
    {
        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah berstatus Lunas.');
        }

        $validated = $request->validate([
            'amount' => ['nullable', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($bill, $validated) {
            $payment = Payment::create([
                'bill_id' => $bill->id,
                'user_id' => $bill->user_id,
                'amount' => $validated['amount'] ?? $bill->amount,
                'payment_method' => 'cash',
                'payment_date' => now(),
                'status' => 'approved',
            ]);

            PaymentVerification::create([
                'payment_id' => $payment->id,
                'verified_by' => Auth::id(),
                'status' => 'approved',
                'remarks' => $validated['remarks'] ?? 'Pembayaran tunai diterima langsung oleh pemilik.',
            ]);

            $bill->update(['status' => 'paid']);

            ActivityLogger::log('Mencatat pembayaran tunai', $payment, [
                'bill_number' => $bill->bill_number,
                'amount' => $payment->amount,
            ]);
        });

        return back()->with('success', 'Pembayaran tunai berhasil dicatat dan tagihan kini Lunas.');
    }

    private function processVerification(Payment $payment, string $status, ?string $remarks = null): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($payment, $status, $remarks) {
            $payment->update(['status' => $status]);

            PaymentVerification::create([
                'payment_id' => $payment->id,
                'verified_by' => Auth::id(),
                'status' => $status,
                'remarks' => $remarks,
            ]);

            if ($payment->bill) {
                $payment->bill->update([
                    'status' => $status === 'approved' ? 'paid' : 'unpaid',
                ]);
            }

            ActivityLogger::log(
                $status === 'approved' ? 'Menyetujui pembayaran' : 'Menolak pembayaran',
                $payment,
                [
                    'status' => $status,
                    'remarks' => $remarks,
                ]
            );
        });

        $message = $status === 'approved'
            ? 'Pembayaran berhasil diverifikasi! Status tagihan kini Lunas.'
            : 'Pembayaran telah ditolak. Status tagihan dikembalikan menjadi Belum Dibayar.';

        return back()->with('success', $message);
    }
}