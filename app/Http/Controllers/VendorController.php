<?php

namespace App\Http\Controllers;

use App\Models\VendorRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    /**
     * Show the become a seller form.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('vendor.become-seller', compact('categories'));
    }

    /**
     * Store a new vendor request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:vendor_requests,email',
            'phone' => 'nullable|string|max:20',
            'shop_name' => 'required|string|max:255',
            'product_category' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000',
        ]);

        // Check if user is logged in
        $userId = Auth::check() ? Auth::id() : null;

        // Check if email already has a pending or approved request
        $existingRequest = VendorRequest::where('email', $request->email)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return back()->withInput()->with('error', 'A vendor request with this email already exists.');
        }

        VendorRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'shop_name' => $request->shop_name,
            'product_category' => $request->product_category,
            'message' => $request->message,
            'user_id' => $userId,
        ]);

        return redirect()->back()->with('success', 'Your vendor request has been submitted successfully! We will review your application and get back to you soon.');
    }
}
