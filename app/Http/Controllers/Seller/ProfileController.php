<?php

namespace App\Http\Controllers\Seller;

use App\Models\SellerDocument;
use App\Services\SellerAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show seller profile
     */
    public function show(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('viewProfile', $seller);

        return view('seller.profile.show', compact('seller'));
    }

    /**
     * Show edit profile form
     */
    public function edit(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('updateProfile', $seller);

        $categories = \App\Models\Category::all();

        return view('seller.profile.edit', compact('seller', 'categories'));
    }

    /**
     * Update seller profile
     */
    public function update(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('updateProfile', $seller);

        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'logo' => 'nullable|image|max:2048',
            'banner' => 'nullable|image|max:5120',
        ]);

        $changes = [];

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($seller->logo_path) {
                Storage::disk('public')->delete($seller->logo_path);
            }
            $logoPath = $request->file('logo')->store('sellers/logos', 'public');
            $validated['logo_path'] = $logoPath;
            $changes['logo_path'] = ['changed', 'updated'];
        }

        // Handle banner upload
        if ($request->hasFile('banner')) {
            if ($seller->banner_path) {
                Storage::disk('public')->delete($seller->banner_path);
            }
            $bannerPath = $request->file('banner')->store('sellers/banners', 'public');
            $validated['banner_path'] = $bannerPath;
            $changes['banner_path'] = ['changed', 'updated'];
        }

        // Track other changes
        foreach (['shop_name', 'description', 'category_id', 'city', 'state', 'country', 'phone'] as $field) {
            if (isset($validated[$field]) && $seller->$field != $validated[$field]) {
                $changes[$field] = [$seller->$field, $validated[$field]];
            }
        }

        $seller->update($validated);

        if (!empty($changes)) {
            SellerAuditService::logProfileUpdated($seller, $changes);
        }

        return redirect()->route('seller.profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show bank details form
     */
    public function bankDetails(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('updateProfile', $seller);

        return view('seller.profile.bank-details', compact('seller'));
    }

    /**
     * Update bank details
     */
    public function updateBankDetails(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('updateProfile', $seller);

        $validated = $request->validate([
            'bank_account_holder' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:30',
            'bank_ifsc_code' => 'nullable|string|size:11',
            'bank_name' => 'nullable|string|max:100',
        ]);

        // Note: In production, encrypt sensitive bank data
        $seller->update($validated);

        return redirect()->route('seller.profile.bank-details')
            ->with('success', 'Bank details updated successfully!');
    }

    /**
     * Show documents/verification page
     */
    public function documents(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('uploadDocuments', $seller);

        $documents = $seller->documents()->get();

        return view('seller.profile.documents', compact('seller', 'documents'));
    }

    /**
     * Upload verification document
     */
    public function uploadDocument(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('uploadDocuments', $seller);

        $validated = $request->validate([
            'document_type' => 'required|in:pan,aadhaar,gst,business_license',
            'document_number' => 'nullable|string|max:100',
            'document_file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png',
        ]);

        $documentPath = $request->file('document_file')->store('seller-documents', 'public');

        $document = $seller->documents()->create([
            'document_type' => $validated['document_type'],
            'document_number' => $validated['document_number'],
            'document_path' => $documentPath,
        ]);

        SellerAuditService::logDocumentUploaded($seller, $document->id, $validated['document_type']);

        return back()->with('success', 'Document uploaded successfully! It will be reviewed by our team.');
    }

    /**
     * Delete document
     */
    public function deleteDocument(SellerDocument $document)
    {
        $seller = auth()->user()->seller;

        if ($document->seller_id !== $seller->id) {
            abort(403);
        }

        Storage::disk('public')->delete($document->document_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully!');
    }
}
