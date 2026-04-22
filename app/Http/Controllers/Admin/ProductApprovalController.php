<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Services\SellerAuditService;
use Illuminate\Http\Request;

class ProductApprovalController extends Controller
{
    /**
     * Display pending products for admin review
     */
    public function index(Request $request)
    {
        $this->authorize('isAdmin');

        $query = Product::where('approval_status', 'pending');

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by product name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->with('seller', 'category')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        return view('admin.products.pending', compact('products'));
    }

    /**
     * Show product details for approval review
     */
    public function show(Product $product)
    {
        $this->authorize('isAdmin');

        if ($product->approval_status !== 'pending') {
            return redirect()->route('admin.products.pending')
                ->with('warning', 'Product is not pending approval.');
        }

        return view('admin.products.review', compact('product'));
    }

    /**
     * Approve a product
     */
    public function approve(Request $request, Product $product)
    {
        $this->authorize('isAdmin');

        $product->approve(auth()->id());

        return redirect()->route('admin.products.pending')
            ->with('success', 'Product approved successfully!');
    }

    /**
     * Reject a product
     */
    public function reject(Request $request, Product $product)
    {
        $this->authorize('isAdmin');

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $product->reject(auth()->id(), $validated['rejection_reason']);

        return redirect()->route('admin.products.pending')
            ->with('success', 'Product rejected. Seller has been notified.');
    }
}
