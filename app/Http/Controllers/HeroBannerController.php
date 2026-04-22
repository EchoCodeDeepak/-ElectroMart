<?php

namespace App\Http\Controllers;

use App\Models\HeroBanner;
use Illuminate\Http\Request;

class HeroBannerController extends Controller
{
    /**
     * Get available banners for frontend display.
     */
    public function getBanners()
    {
        $banners = HeroBanner::available()
            ->ordered()
            ->get();

        return response()->json($banners);
    }
}
