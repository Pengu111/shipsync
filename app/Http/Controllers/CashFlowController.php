<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class CashFlowController extends Controller
{
    public function index(Request $request)
    {
        $periodInput = $request->input('period', now()->format('Y-m'));

        $period = Carbon::parse($periodInput . '-01');
        $start  = $period->copy()->startOfMonth();
        $cutoff = $period->copy()->endOfMonth();

        $accountIdKas = 1; // id akun Kas (1101)

        // =========================
        // TOTAL KAS MASUK / KELUAR
        // =========================
        $kasMasuk = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->sum('jd.debit');

        $kasKeluar = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->sum('jd.credit');

        $netCash = $kasMasuk - $kasKeluar;

        // =========================
        // GROUP KAS MASUK (DEBIT KAS) per reference_type
        // =========================
        $groupMasuk = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                DB::raw("COALESCE(je.reference_type,'(no_ref)') as reference_type"),
                DB::raw("SUM(jd.debit) as total")
            )
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->where('jd.debit', '>', 0)
            ->groupBy(DB::raw("COALESCE(je.reference_type,'(no_ref)')"))
            ->orderByDesc('total')
            ->get();

        // =========================
        // GROUP KAS KELUAR (KREDIT KAS) per reference_type
        // =========================
        $groupKeluar = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                DB::raw("COALESCE(je.reference_type,'(no_ref)') as reference_type"),
                DB::raw("SUM(jd.credit) as total")
            )
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->where('jd.credit', '>', 0)
            ->groupBy(DB::raw("COALESCE(je.reference_type,'(no_ref)')"))
            ->orderByDesc('total')
            ->get();

        // DETAIL EXPENSE PER CATEGORY
        // =========================
        $expenseByCategory = DB::table('expenses as e')
            ->select(
                'e.category',
                DB::raw('SUM(e.amount) as total')
            )
            ->whereBetween('e.expense_date', [
                $start->toDateString(),
                $cutoff->toDateString()
            ])
            ->groupBy('e.category')
            ->orderByDesc('total')
            ->get();

        return view('reports.cash_flow', [
            'periodInput' => $periodInput,
            'start'       => $start,
            'cutoff'      => $cutoff,

            'kasMasuk'    => $kasMasuk,
            'kasKeluar'   => $kasKeluar,
            'netCash'     => $netCash,

            'groupMasuk'  => $groupMasuk,
            'groupKeluar' => $groupKeluar,
            'expenseByCategory' => $expenseByCategory,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $periodInput = $request->input('period', now()->format('Y-m'));

        $period = Carbon::parse($periodInput . '-01');
        $start  = $period->copy()->startOfMonth();
        $cutoff = $period->copy()->endOfMonth();

        $accountIdKas = 1;

        // TOTAL
        $kasMasuk = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->sum('jd.debit');

        $kasKeluar = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->sum('jd.credit');

        $netCash = $kasMasuk - $kasKeluar;

        // GROUP MASUK
        $groupMasuk = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                DB::raw("COALESCE(je.reference_type,'(no_ref)') as reference_type"),
                DB::raw("SUM(jd.debit) as total")
            )
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->where('jd.debit', '>', 0)
            ->groupBy(DB::raw("COALESCE(je.reference_type,'(no_ref)')"))
            ->orderByDesc('total')
            ->get();

        // GROUP KELUAR
        $groupKeluar = DB::table('journal_details as jd')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                DB::raw("COALESCE(je.reference_type,'(no_ref)') as reference_type"),
                DB::raw("SUM(jd.credit) as total")
            )
            ->where('jd.account_id', $accountIdKas)
            ->whereBetween('je.date', [$start->toDateString(), $cutoff->toDateString()])
            ->where('jd.credit', '>', 0)
            ->groupBy(DB::raw("COALESCE(je.reference_type,'(no_ref)')"))
            ->orderByDesc('total')
            ->get();

            // =========================

        // DETAIL EXPENSE PER CATEGORY
        // =========================
        $expenseByCategory = DB::table('expenses as e')
            ->select(
                'e.category',
                DB::raw('SUM(e.amount) as total')
            )
            ->whereBetween('e.expense_date', [
                $start->toDateString(),
                $cutoff->toDateString()
            ])
            ->groupBy('e.category')
            ->orderByDesc('total')
            ->get();


        $data = [
            'periodInput' => $periodInput,
            'start'       => $start,
            'cutoff'      => $cutoff,

            'kasMasuk'    => $kasMasuk,
            'kasKeluar'   => $kasKeluar,
            'netCash'     => $netCash,

            'groupMasuk'  => $groupMasuk,
            'groupKeluar' => $groupKeluar,
            'expenseByCategory' => $expenseByCategory,
        ];

        $pdf = Pdf::loadView('reports.cash_flow_pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('cash-flow-' . $periodInput . '.pdf');
    }
}
