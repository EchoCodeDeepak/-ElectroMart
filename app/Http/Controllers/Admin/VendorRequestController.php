<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\VendorRequestApproved;
use App\Mail\VendorRequestRejected;

class VendorRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('view vendor requests'), 403);

        $query = $request->input('q');
        $status = $request->input('status');

        $vendorRequestsQuery = VendorRequest::with(['user', 'approver']);

        if ($query) {
            $vendorRequestsQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('shop_name', 'like', "%{$query}%")
                  ->orWhere('product_category', 'like', "%{$query}%");
            });
        }

        if ($status) {
            $vendorRequestsQuery->where('status', $status);
        }

        $vendorRequests = $vendorRequestsQuery->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.vendor-requests.index', compact('vendorRequests', 'query', 'status'));
    }

    /**
     * Display the specified resource.
     */
    public function show(VendorRequest $vendorRequest)
    {
        abort_if(!auth()->user()->can('view vendor requests'), 403);

        return view('admin.vendor-requests.show', compact('vendorRequest'));
    }

    /**
     * Approve a vendor request.
     */
    public function approve(VendorRequest $vendorRequest)
    {
        abort_if(!auth()->user()->can('approve vendor requests'), 403);

        if (!$vendorRequest->isPending()) {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        // Check if user already exists
        $user = User::where('email', $vendorRequest->email)->first();

        if (!$user) {
            // Create new user with seller role
            $password = Str::random(8);
            $user = User::create([
                'name' => $vendorRequest->name,
                'email' => $vendorRequest->email,
                'password' => Hash::make($password),
            ]);
            $user->assignRole('seller');
        } else {
            // Assign seller role to existing user
            if (!$user->hasRole('seller')) {
                $user->assignRole('seller');
            }
        }

        // Update vendor request
        $vendorRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'user_id' => $user->id,
        ]);

        // Send email notification
        try {
            Mail::to($vendorRequest->email)->send(new VendorRequestApproved($vendorRequest, $user, isset($password) ? $password : null));
        } catch (\Exception $e) {
            // Log error but don't fail the approval
            \Log::error('Failed to send vendor approval email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Vendor request approved successfully. Login credentials have been sent to the vendor.');
    }

    /**
     * Reject a vendor request.
     */
    public function reject(Request $request, VendorRequest $vendorRequest)
    {
        abort_if(!auth()->user()->can('reject vendor requests'), 403);

        if (!$vendorRequest->isPending()) {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        $vendorRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        // Send email notification
        try {
            Mail::to($vendorRequest->email)->send(new VendorRequestRejected($vendorRequest));
        } catch (\Exception $e) {
            \Log::error('Failed to send vendor rejection email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Vendor request rejected successfully.');
    }
}
