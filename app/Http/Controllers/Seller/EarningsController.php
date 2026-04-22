<?php

namespace App\Http\Controllers\Seller;

use App\Services\CommissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EarningsController extends Controller
{
    protected $commissionService;

    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    /**
     * Display earnings dashboard
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('viewEarnings', $seller);

        $summary = $this->commissionService->getEarningsSummary($seller);

        // Earnings history
        $earnings = $seller->earnings()
            ->with('order', 'orderItem.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('seller.earnings.index', compact('seller', 'summary', 'earnings'));
    }

    /**
     * Display earnings reports
     */
    public function reports(Request $request)
    {
        $seller = auth()->user()->seller;
        $this->authorize('viewEarnings', $seller);

        $period = $request->get('period', 'month'); // month, quarter, year
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $from = now()->setYear($year)->setMonth($month)->startOfMonth();
        $to = now()->setYear($year)->setMonth($month)->endOfMonth();

        if ($period === 'quarter') {
            $quarter = ceil($month / 3);
            $from = \Carbon\Carbon::createFromDate($year, ($quarter - 1) * 3 + 1, 1)->startOfDay();
            $to = \Carbon\Carbon::createFromDate($year, $quarter * 3, 1)->endOfMonth();
        } elseif ($period === 'year') {
            $from = \Carbon\Carbon::createFromDate($year, 1, 1)->startOfDay();
            $to = \Carbon\Carbon::createFromDate($year, 12, 31)->endOfDay();
        }

        $reportData = [
            'period' => $period,
            'year' => $year,
            'month' => $month,
            'from' => $from,
            'to' => $to,
            'total_gross' => $seller->earnings()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$from, $to])
                ->sum('gross_amount'),
            'total_commission' => $seller->earnings()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$from, $to])
                ->sum('commission_amount'),
            'total_net' => $seller->earnings()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$from, $to])
                ->sum('net_amount'),
            'total_orders' => $seller->earnings()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$from, $to])
                ->distinct('order_id')
                ->count('order_id'),
        ];

        // Monthly breakdown
        $monthlyData = $seller->earnings()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(net_amount) as total')
            ->groupBy('month')
            ->get();

        return view('seller.earnings.reports', compact('seller', 'reportData', 'monthlyData'));
    }

    /**
     * Get earnings data via API
     */
    public function getData(Request $request)
    {
        $seller = auth()->user()->seller;
        $days = $request->get('days', 30);

        $from = now()->subDays($days)->startOfDay();
        $to = now()->endOfDay();

        $data = $seller->earnings()
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(net_amount) as earnings')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }
}
