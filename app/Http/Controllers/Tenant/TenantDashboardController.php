<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Occupancy;
use Illuminate\Http\Request;

class TenantDashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $occupancy = Occupancy::with('room')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        $pendingBooking = $occupancy
            ? null
            : Occupancy::with('room')
                ->where('user_id', $user->id)
                ->where('status', 'pending')
                ->latest()
                ->first();

        $bills = Bill::where('user_id', $user->id)
            ->latest()
            ->get();

        $activeBill = $bills->whereIn('status', ['unpaid', 'overdue', 'pending'])->first();
        $unpaidBillsCount = $bills->whereIn('status', ['unpaid', 'overdue'])->count();
        $pendingBillsCount = $bills->where('status', 'pending')->count();

        return view('tenant.dashboard', compact(
            'user',
            'occupancy',
            'pendingBooking',
            'bills',
            'activeBill',
            'unpaidBillsCount',
            'pendingBillsCount'
        ));
    }
}