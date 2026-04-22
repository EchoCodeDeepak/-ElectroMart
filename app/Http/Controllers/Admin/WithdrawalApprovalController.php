<?php

namespace App\Http\Controllers\Admin;

use App\Models\SellerWithdrawal;
use Illuminate\Http\Request;

class WithdrawalApprovalController extends Controller
{
    /**
     * Display pending withdrawal requests
     */
    public function index(Request $request)
    {
        $this->authorize('isAdmin');

        $query = SellerWithdrawal::where('status', 'requested');

        if ($request->has('seller_id')) {
            $query->where('seller_id', $request->seller_id);
        }

        $withdrawals = $query->with('seller')
            ->orderBy('requested_at', 'asc')
            ->paginate(20);

        return view('admin.withdrawals.pending', compact('withdrawals'));
    }

    /**
     * Show withdrawal details
     */
    public function show(SellerWithdrawal $withdrawal)
    {
        $this->authorize('isAdmin');

        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    /**
     * Approve withdrawal
     */
    public function approve(SellerWithdrawal $withdrawal)
    {
        $this->authorize('isAdmin');

        $withdrawal->approve(auth()->id());

        // Send notification to seller
        $withdrawal->seller->user->notify(
            new \App\Notifications\WithdrawalApproved($withdrawal)
        );

        return back()->with('success', 'Withdrawal approved successfully!');
    }

    /**
     * Reject withdrawal
     */
    public function reject(Request $request, SellerWithdrawal $withdrawal)
    {
        $this->authorize('isAdmin');

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $withdrawal->reject(auth()->id(), $validated['rejection_reason']);

        // Send notification to seller
        $withdrawal->seller->user->notify(
            new \App\Notifications\WithdrawalRejected($withdrawal, $validated['rejection_reason'])
        );

        return back()->with('success', 'Withdrawal rejected. Seller has been notified.');
    }
}
