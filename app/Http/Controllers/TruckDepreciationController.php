<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\TruckDepreciation;
use Carbon\Carbon;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalDetail;
use Illuminate\Support\Facades\DB;

class TruckDepreciationController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::today();

        // Ambil period dari query ?period=YYYY-MM (dari input type="month")
        $periodInput = $request->get('period');

        if ($periodInput) {
            try {
                $periodDate = Carbon::createFromFormat('Y-m', $periodInput)->startOfMonth();
                $year       = $periodDate->year;
                $month      = $periodDate->month;
                $period     = $periodInput;
            } catch (\Exception $e) {
                // Kalau format salah, fallback ke bulan sekarang
                $year   = $now->year;
                $month  = $now->month;
                $period = null;
            }
        } else {
            // Default: bulan sekarang
            $year   = $now->year;
            $month  = $now->month;
            $period = null;
        }

        // Ambil depresiasi untuk tahun & bulan ini
        $depreciations = TruckDepreciation::with('truck')
            ->where('period_year', $year)
            ->where('period_month', $month)
            ->orderBy('truck_id')
            ->get();

        $total = $depreciations->sum('amount');

        // View butuh: $depreciations, $total, $year, $month, $period
        return view('depreciation.index', compact(
            'depreciations',
            'total',
            'year',
            'month',
            'period'
        ));
    }

    public function run(Request $request)
    {
        // Ambil periode dari form POST (hidden input "period" = YYYY-MM)
        $periodInput = $request->input('period');

        if (!$periodInput) {
            return back()->with('error', 'Periode tidak valid.');
        }

        try {
            $periodDate = Carbon::createFromFormat('Y-m', $periodInput)->startOfMonth();
        } catch (\Exception $e) {
            return back()->with('error', 'Format periode tidak valid. Gunakan YYYY-MM.');
        }

        $year         = $periodDate->year;
        $month        = $periodDate->month;
        $lifeYears    = 8;      // umur manfaat
        $residualRate = 0.10;   // 10% dari harga beli

        DB::transaction(function () use ($month, $year, $lifeYears, $residualRate, $periodDate) {

            // akun-akun penyusutan
            $expenseAccount = Account::where('code', '5301')->firstOrFail(); // Beban Penyusutan Truk
            $accumAccount   = Account::where('code', '1302')->firstOrFail(); // Akumulasi Penyusutan Truk

            // tanggal jurnal = awal bulan periode yang dipilih
            $journalDate = $periodDate->toDateString();

            $trucks = Truck::all();

            foreach ($trucks as $truck) {

                // cek sudah ada penyusutan bulan + tahun ini?
                $exists = TruckDepreciation::where('truck_id', $truck->id)
                    ->where('period_month', $month)
                    ->where('period_year', $year)
                    ->exists();

                if ($exists) {
                    // kalau record depresiasi sudah ada, jangan buat ulang
                    continue;
                }

                // kalau buying_price kosong, skip
                if (!$truck->buying_price) {
                    continue;
                }

                // hitung residual dari persentase harga beli
                $residual = $truck->buying_price * $residualRate;

                // hitung penyusutan bulanan (metode garis lurus)
                $monthly = ($truck->buying_price - $residual) / ($lifeYears * 12);

                // simpan ke tabel trucks_depreciations
                $dep = TruckDepreciation::create([
                    'truck_id'     => $truck->id,
                    'amount'       => $monthly,
                    'period_month' => $month,
                    'period_year'  => $year,
                ]);

                // --- JURNAL OTOMATIS ---

                // cek kalau-kalau sudah pernah ada jurnal depreciation untuk baris ini
                $journalExists = JournalEntry::where('reference_type', 'truck_depreciation')
                    ->where('reference_id', $dep->id)
                    ->exists();

                if ($journalExists) {
                    continue;
                }

                // header jurnal
                $entry = JournalEntry::create([
                    'date'           => $journalDate,
                    'description'    => 'Penyusutan truk '.$truck->name.' ('.$truck->plate_number.') '.$month.'/'.$year,
                    'reference_type' => 'truck_depreciation',
                    'reference_id'   => $dep->id,
                ]);

                // Debit Beban Penyusutan
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $expenseAccount->id,
                    'debit'            => $monthly,
                    'credit'           => 0,
                ]);

                // Kredit Akumulasi Penyusutan
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $accumAccount->id,
                    'debit'            => 0,
                    'credit'           => $monthly,
                ]);
            }
        });

        return redirect()
            ->route('depreciation.index', ['period' => $periodInput])
            ->with('success', "Penyusutan periode {$periodInput} berhasil dihitung & jurnal dicatat!");
    }
}
