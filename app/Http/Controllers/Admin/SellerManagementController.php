<?php

namespace App\Http\Controllers\Admin;

use App\Models\SellerProfile;
use App\Models\SellerDocument;
use App\Services\SellerAuditService;
use Illuminate\Http\Request;

class SellerManagementController extends Controller
{
    /**
     * Display all sellers with filters
     */
    public function index(Request $request)
    {
        $this->authorize('isAdmin');

        $query = SellerProfile::with('user');

        // Filter by verification status
        if ($request->has('is_verified')) {
            $query->where('is_verified', $request->is_verified);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Search by shop name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('shop_name', 'like', "%$search%")
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('email', 'like', "%$search%");
                });
        }

        $sellers = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.sellers.index', compact('sellers'));
    }

    /**
     * Show seller profile
     */
    public function show(SellerProfile $seller)
    {
        $this->authorize('isAdmin');

        return view('admin.sellers.show', compact('seller'));
    }

    /**
     * Show seller review page (for verification documents)
     */
    public function review(SellerProfile $seller)
    {
        $this->authorize('isAdmin');

        $documents = $seller->documents()->get();
        $earnings = $seller->earnings()->with('order')->paginate(10);
        $products = $seller->products()->paginate(10);

        return view('admin.sellers.review', compact('seller', 'documents', 'earnings', 'products'));
    }

    /**
     * Verify seller documents and activate
     */
    public function verify(Request $request, SellerProfile $seller)
    {
        $this->authorize('isAdmin');

        $seller->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        // Auto-approve pending documents
        $seller->documents()->update(['is_verified' => true, 'verified_at' => now()]);

        return redirect()->route('admin.sellers.show', $seller)
            ->with('success', 'Seller verified successfully!');
    }

    /**
     * Reject seller and disable account
     */
    public function reject(Request $request, SellerProfile $seller)
    {
        $this->authorize('isAdmin');

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $seller->update([
            'is_active' => false,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        // Notify seller
        $seller->user->notify(new \App\Notifications\SellerRejected($seller, $validated['rejection_reason']));

        return redirect()->route('admin.sellers.index')
            ->with('success', 'Seller account has been disabled.');
    }

    /**
     * Approve a specific document
     */
    public function approveDocument(SellerDocument $document)
    {
        $this->authorize('isAdmin');

        $document->verify(auth()->id());

        return back()->with('success', 'Document verified!');
    }

    /**
     * Reject a specific document
     */
    public function rejectDocument(Request $request, SellerDocument $document)
    {
        $this->authorize('isAdmin');

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $document->reject(auth()->id(), $validated['rejection_reason']);

        return back()->with('success', 'Document rejected. Seller has been notified.');
    }

    /**
     * Toggle seller active status
     */
    public function toggleStatus(SellerProfile $seller)
    {
        $this->authorize('isAdmin');

        $seller->update([
            'is_active' => !$seller->is_active,
        ]);

        $status = $seller->is_active ? 'activated' : 'deactivated';

        return back()->with('success', 'Seller account has been ' . $status . '!');
    }
}
