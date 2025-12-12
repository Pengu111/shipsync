<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class EquityChangesController extends Controller
{
    public function index(Request $request)
    {
        $periodInput = $request->input('period', now()->format('Y-m'));
        $period      = Carbon::parse($periodInput . '-01');
        $cutoff      = $period->copy()->endOfMonth();
        $start       = $period->copy()->startOfMonth();

        // Modal Pemilik (akun equity tanpa laba berjalan)
        $modalAwal = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('a.type', 'Equity')
            ->whereNotIn('a.code', ['3999']) // exclude laba berjalan
            ->where('je.date', '<', $start)
            ->selectRaw("SUM(jd.credit - jd.debit) as total")
            ->value('total') ?? 0;

        // Tambahan Modal bulan ini
        $modalTambah = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('a.type', 'Equity')
            ->whereNotIn('a.code', ['3999'])
            ->whereBetween('je.date', [$start, $cutoff])
            ->selectRaw("SUM(jd.credit - jd.debit) as total")
            ->value('total') ?? 0;

        // Laba Tahun Berjalan bulan ini
        $labaBerjalan = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->whereIn('a.type', ['Revenue', 'Expense'])
            ->where('je.date', '<=', $cutoff->toDateString())
            ->selectRaw("
                SUM(
                    CASE
                        WHEN a.type IN ('Revenue', 'Expense') 
                            THEN jd.credit - jd.debit
                        ELSE 0
                    END
                ) as net
            ")
            ->value('total');
            

        // Modal Akhir
        $modalAkhir = $modalAwal + $modalTambah + $labaBerjalan;

        return view('reports.equity_changes', [
            'periodInput'  => $periodInput,
            'modalAwal'    => $modalAwal,
            'modalTambah'  => $modalTambah,
            'labaBerjalan' => $labaBerjalan,
            'modalAkhir'   => $modalAkhir,
            'cutoff'       => $cutoff,
        ]);
    }

    public function exportPdf(Request $request)
    {
    $periodInput = $request->input('period', now()->format('Y-m'));
        $period      = Carbon::parse($periodInput . '-01');
        $cutoff      = $period->copy()->endOfMonth();
        $start       = $period->copy()->startOfMonth();

        // Modal Pemilik (akun equity tanpa laba berjalan)
        $modalAwal = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('a.type', 'Equity')
            ->whereNotIn('a.code', ['3999']) // exclude laba berjalan
            ->where('je.date', '<', $start)
            ->selectRaw("SUM(jd.credit - jd.debit) as total")
            ->value('total') ?? 0;

        // Tambahan Modal bulan ini
        $modalTambah = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->where('a.type', 'Equity')
            ->whereNotIn('a.code', ['3999'])
            ->whereBetween('je.date', [$start, $cutoff])
            ->selectRaw("SUM(jd.credit - jd.debit) as total")
            ->value('total') ?? 0;

        // Laba Tahun Berjalan bulan ini
        $labaBerjalan = DB::table('accounts as a')
            ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->whereIn('a.type', ['Revenue', 'Expense'])
            ->where('je.date', '<=', $cutoff->toDateString())
            ->selectRaw("
                SUM(
                    CASE
                        WHEN a.type IN ('Revenue', 'Expense') 
                            THEN jd.credit - jd.debit
                        ELSE 0
                    END
                ) as net
            ")
            ->value('total');
            

        // Modal Akhir
        $modalAkhir = $modalAwal + $modalTambah + $labaBerjalan;

        $data = [
            'periodInput'  => $periodInput,
            'cutoff'       => $cutoff ?? null,
            'modalAwal'    => $modalAwal ?? 0,
            'modalTambah'  => $modalTambah ?? 0,
            'labaBerjalan' => $labaBerjalan ?? 0,
            'modalAkhir'   => $modalAkhir ?? 0,
        ];

        $pdf = Pdf::loadView('reports.equity_changes_pdf', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->download('equity-changes-'.$periodInput.'.pdf');
    }
}