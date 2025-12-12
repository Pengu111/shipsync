<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- Ambil bulan dari query ?month=2025-10 (format Y-m) ---
        $monthParam = $request->query('month');

        if ($monthParam) {
            $baseDate = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } else {
            $baseDate   = Carbon::today()->startOfMonth();
            $monthParam = $baseDate->format('Y-m');
        }

        $monthStart = $baseDate->copy()->startOfMonth();
        $monthEnd   = $baseDate->copy()->endOfMonth();

        $year  = (int) $monthStart->format('Y');
        $month = (int) $monthStart->format('m');

        /*
        |----------------------------------------------------------
        | 1. Orders
        |----------------------------------------------------------
        */

        // Semua yang belum done
        $onProcess = Order::where('status', '!=', 'done')->count();

        // Orders done pada bulan yang dipilih
        $ordersDone = Order::where('status', 'done')
            ->whereBetween('order_date', [$monthStart, $monthEnd])
            ->count();

        // Total km order selesai bulan ini
        $totalKm = Order::where('status', 'done')
            ->whereBetween('order_date', [$monthStart, $monthEnd])
            ->sum('km');

        /*
        |----------------------------------------------------------
        | 2. PENDAPATAN (Revenue) dari INVOICES
        |   - status: posted + paid  (akrual)
        |----------------------------------------------------------
        */
        $revenue = Invoice::whereIn('status', ['posted', 'paid'])
            ->whereBetween('invoice_date', [$monthStart, $monthEnd])
            ->sum('total_amount');

        /*
        |----------------------------------------------------------
        | 3. BIAYA (Expenses)
        |   A. Tabel expenses (fuel, maintenance, dll)
        |   B. Penyusutan truk (truck_depreciation)
        |   C. Gaji driver (driver_salaries)
        |----------------------------------------------------------
        */

        // A. Expenses harian (tabel expenses)
        $expenseFromTable = Expense::whereBetween('expense_date', [$monthStart, $monthEnd])
            ->sum('amount');

        // A2. Breakdown per kategori untuk chart pie
        $expenseByCategory = Expense::whereBetween('expense_date', [$monthStart, $monthEnd])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category'); // ['Fuel' => xxx, 'Maintenance' => yyy, ...]

        // B. Penyusutan truk
        $depreciationExpense = DB::table('trucks_depreciation')
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->sum('amount');

        // C. Gaji driver (pakai field period = tanggal awal bulan)
        $driverSalaryExpense = DB::table('drivers_salary')
            ->whereDate('period', $monthStart->toDateString())
            ->sum('total_salary');

        // Total biaya
        $totalExpense = $expenseFromTable + $depreciationExpense + $driverSalaryExpense;

        // Laba bersih
        $profit = $revenue - $totalExpense;

        /*
        |----------------------------------------------------------
        | 4. KPI tambahan
        |----------------------------------------------------------
        */

        $revenuePerKm = $totalKm > 0 ? $revenue / $totalKm : 0;
        $costPerKm    = $totalKm > 0 ? $totalExpense / $totalKm : 0;
        $avgRevenuePerOrder = $ordersDone > 0 ? $revenue / $ordersDone : 0;

        /*
        |----------------------------------------------------------
        | 5. Revenue per Service (buat chart bar)
        |----------------------------------------------------------
        */
        $ordersForService = Order::with('service')
            ->where('status', 'done')
            ->whereBetween('order_date', [$monthStart, $monthEnd])
            ->get();

        $serviceRevenueMap = $ordersForService
            ->groupBy(function ($order) {
                return $order->service->name ?? 'Unknown';
            })
            ->map(function ($group) {
                return $group->sum('total_price');
            });

        $revenueByService = [
            'labels' => $serviceRevenueMap->keys()->values(),
            'data'   => $serviceRevenueMap->values()->values(),
        ];

                /*
        |----------------------------------------------------------
        | 6. TOP DRIVER BY KM (bulan ini)
        |----------------------------------------------------------
        */
        $driversKm = Order::with('driver')
            ->where('status', 'done')
            ->whereBetween('order_date', [$monthStart, $monthEnd])
            ->selectRaw('driver_id, SUM(km) as total_km')
            ->groupBy('driver_id')
            ->orderByDesc('total_km')
            ->take(8)
            ->get();

        $topDriversKm = [
            'labels' => $driversKm->map(function ($row) {
                return $row->driver->name ?? ('Driver #' . $row->driver_id);
            })->values(),
            'data'   => $driversKm->pluck('total_km')->values(),
        ];


        /*
        |----------------------------------------------------------
        | 7. Data chart Pendapatan vs Biaya (6 bulan terakhir)
        |----------------------------------------------------------
        */
        $chartLabels  = [];
        $chartRevenue = [];
        $chartExpense = [];

        $cursor = $baseDate->copy()->subMonths(5)->startOfMonth();
        while ($cursor <= $monthEnd) {

            $cYear  = (int) $cursor->format('Y');
            $cMonth = (int) $cursor->format('m');

            $start = $cursor->copy()->startOfMonth();
            $end   = $cursor->copy()->endOfMonth();

            // Revenue per bulan (invoice)
            $monthRevenue = Invoice::whereIn('status', ['posted', 'paid'])
                ->whereBetween('invoice_date', [$start, $end])
                ->sum('total_amount');

            // Expense per bulan:
            $monthExpenseBasic = Expense::whereBetween('expense_date', [$start, $end])
                ->sum('amount');

            $monthDepreciation = DB::table('trucks_depreciation')
                ->where('period_year', $cYear)
                ->where('period_month', $cMonth)
                ->sum('amount');

            $monthDriverSalary = DB::table('drivers_salary')
                ->whereDate('period', $start->toDateString())
                ->sum('total_salary');

            $monthExpense = $monthExpenseBasic + $monthDepreciation + $monthDriverSalary;

            $chartLabels[]  = $cursor->format('M Y');
            $chartRevenue[] = $monthRevenue;
            $chartExpense[] = $monthExpense;

            $cursor->addMonth();
        }

        $chartData = [
            'labels'  => $chartLabels,
            'revenue' => $chartRevenue,
            'expense' => $chartExpense,
        ];

        // untuk <input type="month">
        $currentMonth = $monthParam;

        return view('dashboard.index', compact(
            'onProcess',
            'ordersDone',
            'revenue',
            'totalExpense',
            'profit',
            'totalKm',
            'revenuePerKm',
            'costPerKm',
            'avgRevenuePerOrder',
            'expenseFromTable',
            'depreciationExpense',
            'driverSalaryExpense',
            'expenseByCategory',
            'revenueByService',
            'chartData',
            'topDriversKm',
            'currentMonth'
        ));
    }
}
