<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class BalanceSheetController extends Controller
{
    public function index(Request $request)
    {
        // Periode dari query string: YYYY-MM (contoh: 2025-10)
        $periodInput = $request->input('period', now()->format('Y-m'));

        // Awal & akhir bulan dari periode
        $period = Carbon::parse($periodInput . '-01')->startOfMonth();
        $cutoff = $period->copy()->endOfMonth(); // posisi keuangan per akhir bulan

        // -------------------------
        // 1) Saldo akun neraca
        // -------------------------
        $accounts = DB::table('accounts as a')
            ->leftJoin('journal_details as jd', 'jd.account_id', '=', 'a.id')
            ->leftJoin('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
            ->select(
                'a.id',
                'a.code',
                'a.name',
                'a.type',
                DB::raw("
                    SUM(
                        CASE
                            WHEN a.type = 'Asset' THEN jd.debit - jd.credit
                            WHEN a.type IN ('Liability', 'Equity') THEN jd.credit - jd.debit
                            ELSE 0
                        END
                    ) AS balance
                ")
            )
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('je.date')
                  ->orWhere('je.date', '<=', $cutoff->toDateString());
            })
            ->groupBy('a.id', 'a.code', 'a.name', 'a.type')
            ->orderBy('a.type')
            ->orderBy('a.code')
            ->get();

        $assets      = $accounts->where('type', 'Asset');
        $liabilities = $accounts->where('type', 'Liability');
        $equities    = $accounts->where('type', 'Equity');

        // -------------------------
        // 2) Hitung laba tahun berjalan
        // -------------------------
        // 2) Hitung laba tahun berjalan (boleh <= cutoff, karena datamu baru Oktober)
        $netIncome = DB::table('accounts as a')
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
            ->value('net');

        $netIncome = $netIncome ?? 0;


        // bikin baris pseudo untuk ditampilkan di Ekuitas
        $profitRow = (object) [
            'id'      => null,
            'code'    => '3999',
            'name'    => 'Laba / Rugi Tahun Berjalan',
            'type'    => 'Equity',
            'balance' => $netIncome,
        ];

        // tambahkan ke koleksi ekuitas
        $equities = $equities->values(); // reset index
        $equities->push($profitRow);

        // -------------------------
        // 3) Total-total
        // -------------------------
        $totalAssets      = $assets->sum('balance');
        $totalLiabilities = $liabilities->sum('balance');
        $totalEquities    = $equities->sum('balance');
        $totalLiabEquity  = $totalLiabilities + $totalEquities;

        return view('reports.balance_sheet', [
            'periodInput'      => $periodInput,
            'cutoff'           => $cutoff,
            'assets'           => $assets,
            'liabilities'      => $liabilities,
            'equities'         => $equities,
            'totalAssets'      => $totalAssets,
            'totalLiabilities' => $totalLiabilities,
            'totalEquities'    => $totalEquities,
            'totalLiabEquity'  => $totalLiabEquity,
        ]);
    }
    public function exportPdf(Request $request)
    {
    $periodInput = $request->input('period', now()->format('Y-m'));

    $period  = \Carbon\Carbon::parse($periodInput . '-01')->startOfMonth();
    $cutoff  = $period->copy()->endOfMonth();

    // ambil saldo akun sama seperti di index (yang sudah balance)
    $accounts = DB::table('accounts as a')
        ->leftJoin('journal_details as jd', 'jd.account_id', '=', 'a.id')
        ->leftJoin('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
        ->select(
            'a.id',
            'a.code',
            'a.name',
            'a.type',
            DB::raw("
                SUM(
                    CASE
                        WHEN a.type = 'Asset' THEN jd.debit - jd.credit
                        WHEN a.type IN ('Liability', 'Equity') THEN jd.credit - jd.debit
                        ELSE 0
                    END
                ) AS balance
            ")
        )
        ->where(function ($q) use ($cutoff) {
            $q->whereNull('je.date')
              ->orWhere('je.date', '<=', $cutoff->toDateString());
        })
        ->groupBy('a.id', 'a.code', 'a.name', 'a.type')
        ->orderBy('a.type')
        ->orderBy('a.code')
        ->get();

    $assets      = $accounts->where('type', 'Asset');
    $liabilities = $accounts->where('type', 'Liability');
    $equities    = $accounts->where('type', 'Equity');

    // hitung laba tahun berjalan seperti versi kamu yang sudah pas
    $netIncome = DB::table('accounts as a')
        ->join('journal_details as jd', 'jd.account_id', '=', 'a.id')
        ->join('journal_entries as je', 'je.id', '=', 'jd.journal_entry_id')
        ->whereIn('a.type', ['Revenue', 'Expense'])
        ->where('je.date', '<=', $cutoff->toDateString())
        ->selectRaw("
            SUM(
                CASE
                    WHEN a.type IN ('Revenue','Expense')
                        THEN jd.credit - jd.debit
                    ELSE 0
                END
            ) as net
        ")
        ->value('net');

    $netIncome = $netIncome ?? 0;

    $profitRow = (object) [
        'id'      => null,
        'code'    => '3999',
        'name'    => 'Laba / Rugi Tahun Berjalan',
        'type'    => 'Equity',
        'balance' => $netIncome,
    ];

    $equities = $equities->values();
    $equities->push($profitRow);

    $totalAssets      = $assets->sum('balance');
    $totalLiabilities = $liabilities->sum('balance');
    $totalEquities    = $equities->sum('balance');
    $totalLiabEquity  = $totalLiabilities + $totalEquities;

    $data = [
        'periodInput'      => $periodInput,
        'cutoff'           => $cutoff,
        'assets'           => $assets,
        'liabilities'      => $liabilities,
        'equities'         => $equities,
        'totalAssets'      => $totalAssets,
        'totalLiabilities' => $totalLiabilities,
        'totalEquities'    => $totalEquities,
        'totalLiabEquity'  => $totalLiabEquity,
    ];

    $pdf = Pdf::loadView('reports.balance_sheet_pdf', $data)
        ->setPaper('a4', 'portrait');

    $filename = 'balance-sheet-' . $periodInput . '.pdf';

    return $pdf->download($filename);
    }
}
