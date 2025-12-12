<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfitLossController extends Controller
{
    public function index(Request $request)
    {
        // period dari query string: YYYY-MM
        $periodInput = $request->input('period', now()->format('Y-m'));
        $start = Carbon::parse($periodInput . '-01')->startOfMonth();
        $end   = (clone $start)->endOfMonth();

        $rows = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                'a.id',
                'a.code',
                'a.name',
                'a.type',
                DB::raw("
                    SUM(
                        CASE
                            WHEN a.type = 'Revenue' THEN jd.credit - jd.debit
                            WHEN a.type = 'Expense' THEN jd.debit - jd.credit
                            ELSE 0
                        END
                    ) as amount
                ")
            )
            ->whereBetween('je.date', [$start->toDateString(), $end->toDateString()])
            ->whereIn('a.type', ['Revenue', 'Expense'])
            ->groupBy('a.id', 'a.code', 'a.name', 'a.type')
            ->having('amount', '<>', 0)
            ->orderByRaw("FIELD(a.type, 'Revenue','Expense'), a.code")
            ->get();

        $revenues     = $rows->where('type', 'Revenue');
        $expenses     = $rows->where('type', 'Expense');
        $totalRevenue = $revenues->sum('amount');
        $totalExpense = $expenses->sum('amount');
        $netProfit    = $totalRevenue - $totalExpense;

        return view('reports.profit_loss', [
            'periodInput'   => $periodInput,
            'start'         => $start,
            'end'           => $end,
            'revenues'      => $revenues,
            'expenses'      => $expenses,
            'totalRevenue'  => $totalRevenue,
            'totalExpense'  => $totalExpense,
            'netProfit'     => $netProfit,
        ]);
    }

    public function exportPdf(Request $request)
    {
    $periodInput = $request->input('period', now()->format('Y-m'));

    $start = Carbon::parse($periodInput . '-01')->startOfMonth();
    $end   = (clone $start)->endOfMonth();

    // === query sama persis dengan index() ===
    $rows = DB::table('accounts as a')
        ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
        ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
        ->select(
            'a.id', 'a.code', 'a.name', 'a.type',
            DB::raw("
                SUM(
                    CASE
                        WHEN a.type = 'Revenue' THEN jd.credit - jd.debit
                        WHEN a.type = 'Expense' THEN jd.debit - jd.credit
                        ELSE 0
                    END
                ) as amount
            ")
        )
        ->whereBetween('je.date', [$start->toDateString(), $end->toDateString()])
        ->whereIn('a.type', ['Revenue', 'Expense'])
        ->groupBy('a.id', 'a.code', 'a.name', 'a.type')
        ->having('amount', '<>', 0)
        ->orderByRaw("FIELD(a.type, 'Revenue','Expense'), a.code")
        ->get();

    $revenues     = $rows->where('type', 'Revenue');
    $expenses     = $rows->where('type', 'Expense');
    $totalRevenue = $revenues->sum('amount');
    $totalExpense = $expenses->sum('amount');
    $netProfit    = $totalRevenue - $totalExpense;

    $netLabel = $netProfit > 0
            ? 'Laba Bersih'
            : ($netProfit < 0 ? 'Rugi Bersih' : 'Impas');

    $data = [
        'periodInput'   => $periodInput,
        'start'         => $start,
        'end'           => $end,
        'revenues'      => $revenues,
        'expenses'      => $expenses,
        'totalRevenue'  => $totalRevenue,
        'totalExpense'  => $totalExpense,
        'netProfit'     => $netProfit,
        'netLabel'      => $netLabel
    ];

    // pakai view khusus PDF
    $pdf = Pdf::loadView('reports.profit_loss_pdf', $data)
              ->setPaper('a4', 'portrait');

    return $pdf->download('profit-loss-'.$periodInput.'.pdf');
    }

}
