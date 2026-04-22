<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    /**
     * Display seller dashboard
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        // Calculate statistics
        $totalProducts = $seller->products()->count();
        $approvedProducts = $seller->products()->where('approval_status', 'approved')->count();
        $pendingApproval = $seller->products()->where('approval_status', 'pending')->count();
        
        // Get all orders from seller's products
        $sellerOrders = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.seller_id', auth()->id())
            ->select('orders.*')
            ->distinct()
            ->get();

        $totalOrders = $sellerOrders->count();
        $pendingOrders = $sellerOrders->whereIn('status', ['placed', 'confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery'])->count();

        $stats = [
            'total_products' => $totalProducts,
            'approved_products' => $approvedProducts,
            'pending_approval' => $pendingApproval,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'this_month_earnings' => $seller->getTotalEarningsThisMonth(),
            'available_balance' => $seller->getAvailableBalance(),
            'seller_rating' => round($seller->rating, 1),
            'total_reviews' => $seller->total_reviews,
        ];

        // Recent orders
        $recentOrders = $seller->earnings()
            ->with(['order' => function($q) { $q->with('user'); }])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('seller.dashboard', compact('seller', 'stats', 'recentOrders'));
    }

    /**
     * Get dashboard stats via API
     */
    public function getStats(Request $request)
    {
        $seller = auth()->user()->seller;
        
        return response()->json($this->commissionService->getEarningsSummary($seller));
    }

    /**
     * Get chart data for dashboard
     */
    public function getChartData(Request $request)
    {
        $seller = auth()->user()->seller;
        $days = $request->get('days', 30);
        $from = now()->subDays($days)->startOfDay();
        $to = now()->endOfDay();

        // Sales trend
        $salesTrend = $seller->earnings()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, SUM(gross_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Order status breakdown
        $sellerOrderIds = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', auth()->id())
            ->pluck('order_items.order_id');

        $orderStatuses = DB::table('orders')
            ->whereIn('id', $sellerOrderIds)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Top products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', auth()->id())
            ->whereBetween('order_items.created_at', [$from, $to])
            ->selectRaw('products.id, products.name, COUNT(*) as order_count, SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('products.id', 'products.name')
            ->orderBy('revenue', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'sales_trend' => $salesTrend,
            'order_statuses' => $orderStatuses,
            'top_products' => $topProducts,
        ]);
    }
}
