<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     * Admin sees full stats + chart data.
     * Cashier sees today's sales summary.
     */
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();

        // Today's sales data (shared by both roles)
        $todaySales = Sale::whereDate('created_at', $today)->get();
        $todayRevenue = $todaySales->sum('total_amount');
        $todaySalesCount = $todaySales->count();

        if ($user->isAdmin()) {
            // Admin-specific data
            $totalProducts = Product::count();
            $lowStockProducts = Product::whereColumn('quantity', '<=', 'low_stock_threshold')->get();
            $totalSales = Sale::count();

            // Chart data: revenue for last 7 days
            $chartLabels = [];
            $chartData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $chartLabels[] = $date->format('M d');
                $chartData[] = Sale::whereDate('created_at', $date)->sum('total_amount');
            }

            return view('dashboard', compact(
                'totalProducts',
                'lowStockProducts',
                'todayRevenue',
                'todaySalesCount',
                'totalSales',
                'chartLabels',
                'chartData'
            ));
        }

        // Cashier dashboard
        return view('dashboard', compact('todayRevenue', 'todaySalesCount'));
    }
}
