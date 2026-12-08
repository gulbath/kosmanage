<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Payment;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate, $totalRevenue, $totalExpense, $netProfit, $payments, $expenses] =
            $this->buildReportData($request);

        return view('owner.reports.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalExpense',
            'netProfit',
            'payments',
            'expenses'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        [$startDate, $endDate, $totalRevenue, $totalExpense, $netProfit, $payments, $expenses] =
            $this->buildReportData($request);

        ActivityLogger::log('Mengekspor laporan keuangan CSV', null, [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        $filename = "laporan-keuangan-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($startDate, $endDate, $totalRevenue, $totalExpense, $netProfit, $payments, $expenses) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Laporan Keuangan KosManage']);
            fputcsv($handle, ['Periode', "{$startDate} s/d {$endDate}"]);
            fputcsv($handle, []);
            fputcsv($handle, ['Ringkasan', 'Nominal (Rp)']);
            fputcsv($handle, ['Total Pemasukan', $totalRevenue]);
            fputcsv($handle, ['Total Pengeluaran', $totalExpense]);
            fputcsv($handle, ['Laba Bersih', $netProfit]);
            fputcsv($handle, []);

            fputcsv($handle, ['RINCIAN PEMASUKAN']);
            fputcsv($handle, ['Tanggal', 'Nomor Tagihan', 'Penyewa', 'Kamar', 'Metode', 'Nominal (Rp)']);
            foreach ($payments as $payment) {
                fputcsv($handle, [
                    optional($payment->payment_date)->format('Y-m-d H:i') ?? '-',
                    $payment->bill->bill_number ?? '-',
                    $payment->user->name ?? '-',
                    $payment->bill->occupancy->room->room_number ?? '-',
                    strtoupper($payment->payment_method ?? 'transfer'),
                    $payment->amount,
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['RINCIAN PENGELUARAN']);
            fputcsv($handle, ['Tanggal', 'Kategori', 'Deskripsi', 'Nominal (Rp)']);
            foreach ($expenses as $expense) {
                fputcsv($handle, [
                    optional($expense->expense_date)->format('Y-m-d') ?? '-',
                    $expense->category,
                    $expense->description ?? '-',
                    $expense->amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildReportData(Request $request): array
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $totalRevenue = Payment::where('status', 'approved')
            ->whereBetween('payment_date', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->sum('amount');

        $totalExpense = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $netProfit = $totalRevenue - $totalExpense;

        $payments = Payment::with(['user', 'bill.occupancy.room'])
            ->where('status', 'approved')
            ->whereBetween('payment_date', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->latest('payment_date')
            ->get();

        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->latest('expense_date')
            ->get();

        return [$startDate, $endDate, $totalRevenue, $totalExpense, $netProfit, $payments, $expenses];
    }
}