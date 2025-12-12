<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Revenue;

class RevenueController extends Controller
{
    /**
     * Display revenue dashboard: total, monthly breakdown and recent payments.
     */
    public function index(Request $request)
    {
        // Total revenue
        $totalRevenue = DB::table('revenues')->sum('amount');

        // Monthly revenue: YYYY-MM => total
        $monthly = DB::table('revenues')
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') AS month, SUM(amount) AS total")
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->get();

        // Prepare labels & values for chart (reverse chronological -> chronological)
        $chartMonths = $monthly->pluck('month')->reverse()->values(); // chronological
        $chartValues = $monthly->pluck('total')->reverse()->values();

        // Recent revenue entries
        $recent = Revenue::with('invoice')
            ->orderBy('paid_at', 'desc')
            ->limit(20)
            ->get();

        return view('revenues.index', compact('totalRevenue', 'monthly', 'chartMonths', 'chartValues', 'recent'));
    }
}
