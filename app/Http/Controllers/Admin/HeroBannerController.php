<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroBannerController extends Controller
{
    /**
     * Display a listing of the banners.
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('view banner'), 403);

        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $banners = HeroBanner::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-banners.index', compact('banners', 'search', 'status'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        abort_if(!auth()->user()->can('create banner'), 403);

        $products = Product::select('id', 'name', 'price')->get();
        return view('admin.hero-banners.create', compact('products'));
    }

    /**
     * Store a newly created banner.
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('create banner'), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'nullable|string|max:100',
            'badge_text' => 'nullable|string|max:50',
            'price' => 'nullable|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|integer|min:0|max:100',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'status' => 'required|in:active,inactive',
            'position' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $publicPath = public_path('storage/hero-banners');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0777, true);
            }
            $filename = time() . '-' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move($publicPath, $filename);
            $validated['image'] = 'hero-banners/' . $filename;
        }

        if (!isset($validated['discount']) && isset($validated['price']) && isset($validated['old_price'])) {
            $validated['discount'] = round((($validated['old_price'] - $validated['price']) / $validated['old_price']) * 100);
        }

        HeroBanner::create($validated);

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Banner created successfully.');
    }

    /**
     * Display the specified banner.
     */
    public function show(HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('view banner'), 403);

        return view('admin.hero-banners.show', compact('heroBanner'));
    }

    /**
     * Show the form for editing the banner.
     */
    public function edit(HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('edit banner'), 403);

        $products = Product::select('id', 'name', 'price')->get();
        return view('admin.hero-banners.edit', compact('heroBanner', 'products'));
    }

    /**
     * Update the specified banner.
     */
    public function update(Request $request, HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('edit banner'), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'nullable|string|max:100',
            'badge_text' => 'nullable|string|max:50',
            'price' => 'nullable|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|integer|min:0|max:100',
            'button_text' => 'nullable|string|max:50',
            'button_link' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'status' => 'required|in:active,inactive',
            'position' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($heroBanner->image && file_exists(public_path('storage/' . $heroBanner->image))) {
                unlink(public_path('storage/' . $heroBanner->image));
            }
            $image = $request->file('image');
            $publicPath = public_path('storage/hero-banners');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0777, true);
            }
            $filename = time() . '-' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $image->move($publicPath, $filename);
            $validated['image'] = 'hero-banners/' . $filename;
        }

        if (!isset($validated['discount']) && isset($validated['price']) && isset($validated['old_price'])) {
            $validated['discount'] = round((($validated['old_price'] - $validated['price']) / $validated['old_price']) * 100);
        }

        $heroBanner->update($validated);

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified banner.
     */
    public function destroy(HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('delete banner'), 403);

        if ($heroBanner->image && file_exists(public_path('storage/' . $heroBanner->image))) {
            unlink(public_path('storage/' . $heroBanner->image));
        }

        $heroBanner->delete();

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Banner deleted successfully.');
    }

    /**
     * Toggle banner status.
     */
    public function toggleStatus(HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('edit banner'), 403);

        $heroBanner->update([
            'status' => $heroBanner->status === 'active' ? 'inactive' : 'active'
        ]);

        return response()->json([
            'success' => true,
            'status' => $heroBanner->status
        ]);
    }

    /**
     * Update banner positions (for drag & drop).
     */
    public function updatePositions(Request $request)
    {
        abort_if(!auth()->user()->can('edit banner'), 403);

        $positions = $request->get('positions', []);

        foreach ($positions as $position => $id) {
            HeroBanner::where('id', $id)->update(['position' => $position]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Duplicate a banner.
     */
    public function duplicate(HeroBanner $heroBanner)
    {
        abort_if(!auth()->user()->can('edit banner'), 403);

        $newBanner = $heroBanner->replicate();
        $newBanner->title = $heroBanner->title . ' (Copy)';
        $newBanner->status = 'inactive';
        $newBanner->position = $heroBanner->position + 1;
        $newBanner->save();

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Banner duplicated successfully.');
    }

    /**
     * Bulk delete banners.
     */
    public function bulkDelete(Request $request)
    {
        abort_if(!auth()->user()->can('delete banner'), 403);

        $ids = $request->get('ids', []);

        $banners = HeroBanner::whereIn('id', $ids)->get();

        foreach ($banners as $banner) {
            if ($banner->image && file_exists(public_path('storage/' . $banner->image))) {
                unlink(public_path('storage/' . $banner->image));
            }
        }

        HeroBanner::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Banners deleted successfully.']);
    }
}
