<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Display the daily sales report.
     * Supports filtering by date.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        $sales = Sale::with(['user', 'items.product'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = $sales->sum('total_amount');
        $totalTransactions = $sales->count();

        // Chart data: revenue for last 7 days
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $chartLabels[] = $d->format('M d');
            $chartData[] = (float) Sale::whereDate('created_at', $d)->sum('total_amount');
        }

        return view('reports.index', compact(
            'sales',
            'date',
            'totalRevenue',
            'totalTransactions',
            'chartLabels',
            'chartData'
        ));
    }

    /**
     * Export sales report as CSV.
     */
    public function exportCsv(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        $sales = Sale::with(['user', 'items.product'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = "sales_report_{$date}.csv";

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($sales) {
            $file = fopen('php://output', 'w');

            // CSV header row
            fputcsv($file, ['Sale ID', 'Cashier', 'Product', 'Qty', 'Unit Price', 'Subtotal', 'Sale Total', 'Date/Time']);

            foreach ($sales as $sale) {
                foreach ($sale->items as $item) {
                    fputcsv($file, [
                        $sale->id,
                        $sale->user->name,
                        $item->product->name,
                        $item->quantity,
                        number_format($item->unit_price, 2),
                        number_format($item->subtotal, 2),
                        number_format($sale->total_amount, 2),
                        $sale->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
