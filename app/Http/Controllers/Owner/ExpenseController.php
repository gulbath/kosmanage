<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\StoreExpenseRequest;
use App\Models\Expense;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->paginate(10);

        return view('owner.expenses.index', compact('expenses'));
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $expense = Expense::create([
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'description' => $request->description,
            'created_by' => $request->user()->id,
        ]);

        ActivityLogger::log('Mencatat pengeluaran operasional', $expense, [
            'category' => $expense->category,
            'amount' => $expense->amount,
        ]);

        return redirect()->route('owner.expenses.index')->with('success', 'Pengeluaran operasional berhasil dicatat.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $details = ['category' => $expense->category, 'amount' => $expense->amount];
        $expense->delete();

        ActivityLogger::log('Menghapus pengeluaran operasional', $expense, $details);

        return redirect()->route('owner.expenses.index')->with('success', 'Pencatatan pengeluaran berhasil dihapus.');
    }
}