<?php

namespace App\Http\Controllers\Seller;

use App\Models\SellerWithdrawal;
use App\Services\SellerAuditService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    /**
     * Display withdrawal history
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('viewWithdrawals', $seller);

        $withdrawals = $seller->withdrawals()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $availableBalance = $seller->getAvailableBalance();

        return view('seller.withdrawals.index', compact('seller', 'withdrawals', 'availableBalance'));
    }

    /**
     * Show withdrawal request form
     */
    public function requestForm(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('requestWithdrawal', $seller);

        $availableBalance = $seller->getAvailableBalance();

        return view('seller.withdrawals.request', compact('seller', 'availableBalance'));
    }

    /**
     * Store withdrawal request
     */
    public function store(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('requestWithdrawal', $seller);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:100|max:' . $seller->getAvailableBalance(),
            'bank_account_holder' => 'required|string|max:255',
            'bank_account_number' => 'required|string|max:30',
            'bank_ifsc_code' => 'required|string|size:11',
            'bank_name' => 'required|string|max:100',
            'withdrawal_method' => 'required|in:bank_transfer,upi',
        ]);

        $withdrawal = $seller->withdrawals()->create([
            'amount' => $validated['amount'],
            'status' => 'requested',
            'bank_account_holder' => $validated['bank_account_holder'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_ifsc_code' => $validated['bank_ifsc_code'],
            'bank_name' => $validated['bank_name'],
            'withdrawal_method' => $validated['withdrawal_method'],
            'requested_at' => now(),
        ]);

        SellerAuditService::logWithdrawalRequested($seller, $withdrawal->id, $validated['amount']);

        return redirect()->route('seller.withdrawals.index')
            ->with('success', 'Withdrawal request submitted! It will be reviewed by the admin.');
    }

    /**
     * Show withdrawal details
     */
    public function show(SellerWithdrawal $withdrawal)
    {
        $seller = auth()->user()->seller;

        if ($withdrawal->seller_id !== $seller->id) {
            abort(403);
        }

        return view('seller.withdrawals.show', compact('withdrawal', 'seller'));
    }
}
