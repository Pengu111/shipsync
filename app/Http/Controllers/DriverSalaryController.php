<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalDetail;

class DriverSalaryController extends Controller
{
    /**
     * Halaman index payroll driver per periode (bulan).
     */
    public function index(Request $request)
    {
        // period dari query: YYYY-MM, default: bulan berjalan
        $periodInput = $request->input('period', now()->format('Y-m'));
        $period      = Carbon::parse($periodInput . '-01')->startOfMonth();

        // Ambil payroll 1 bulan penuh
        $salaries = DriverSalary::with('driver')
            ->whereYear('period', $period->year)
            ->whereMonth('period', $period->month)
            ->orderBy('driver_id')
            ->paginate(20);

        return view('driver_salary.index', [
            'salaries' => $salaries,
            'period'   => $period,
            'rate'     => 3000, // rate bonus per km (ditampilkan di view)
        ]);
    }

    /**
     * Recalculate payroll 1 periode:
     * - hapus data lama + jurnal akrual lama
     * - hitung ulang total km per driver
     * - simpan DriverSalary baru
     * - buat jurnal akrual gaji (Dr Beban, Cr Hutang Gaji)
     */
    public function recalculate(Request $request)
{
    $periodInput = $request->input('period');
    if (!$periodInput) {
        return back()->with('error', 'Periode tidak valid.');
    }

    $period      = Carbon::parse($periodInput . '-01')->startOfMonth();
    $periodStart = $period->copy()->startOfMonth();
    $periodEnd   = $period->copy()->endOfMonth();
    $year        = $period->year;
    $month       = $period->month;

    $rate = 3000;

    DB::beginTransaction();
    try {
        // =========================================
        // 1. HAPUS PAYROLL & JURNAL (YANG BELUM PAID)
        // =========================================

        $unpaidSalaryIds = DriverSalary::whereYear('period', $year)
            ->whereMonth('period', $month)
            ->where('status', '!=', 'paid')
            ->pluck('id');

        if ($unpaidSalaryIds->isNotEmpty()) {
            // hapus jurnal akrual lama (UNPAID saja)
            JournalEntry::where('reference_type', 'driver_salary_accrual')
                ->whereIn('reference_id', $unpaidSalaryIds)
                ->delete();

            // hapus payroll lama (UNPAID saja)
            DriverSalary::whereIn('id', $unpaidSalaryIds)->delete();
        }

        // =========================================
        // 2. HITUNG KM PER DRIVER
        // =========================================
        $rows = DB::table('orders')
            ->select('driver_id', DB::raw('COALESCE(SUM(km),0) as total_km'))
            ->where('status', 'done')
            ->whereBetween('order_date', [
                $periodStart->toDateString(),
                $periodEnd->toDateString()
            ])
            ->groupBy('driver_id')
            ->get();

        $kmByDriver = $rows->pluck('total_km', 'driver_id')->toArray();

        $drivers = Driver::where('is_active', 'Active')->get();

        $expenseAccount = Account::where('code', '5201')->firstOrFail(); // Beban Gaji
        $payableAccount = Account::where('code', '2201')->firstOrFail(); // Hutang Gaji

        foreach ($drivers as $driver) {

            // =========================================
            // 3. SKIP DRIVER YANG SUDAH PAID
            // =========================================
            $paidExists = DriverSalary::where('driver_id', $driver->id)
                ->whereYear('period', $year)
                ->whereMonth('period', $month)
                ->where('status', 'paid')
                ->exists();

            if ($paidExists) {
                continue; // 🔐 jangan disentuh
            }

            $totalKm    = (float)($kmByDriver[$driver->id] ?? 0);
            $baseSalary = (float)$driver->base_salary;
            $bonus      = $totalKm * $rate;
            $total      = $baseSalary + $bonus;

            // =========================================
            // 4. BUAT PAYROLL BARU
            // =========================================
            $salary = DriverSalary::create([
                'driver_id'    => $driver->id,
                'period'       => $period->toDateString(),
                'base_salary'  => $baseSalary,
                'total_km'     => $totalKm,
                'rate_per_km'  => $rate,
                'bonus'        => $bonus,
                'total_salary' => $total,
                'status'       => 'unpaid',
            ]);

            // =========================================
            // 5. JURNAL AKRUAL GAJI
            // =========================================
            $entry = JournalEntry::create([
                'date'           => $periodEnd->toDateString(),
                'description'    => "Akrual gaji driver {$driver->name} periode {$period->format('Y-m')}",
                'reference_type' => 'driver_salary_accrual',
                'reference_id'   => $salary->id,
            ]);

            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $expenseAccount->id,
                'debit'            => $total,
                'credit'           => 0,
            ]);

            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $payableAccount->id,
                'debit'            => 0,
                'credit'           => $total,
            ]);
        }

        DB::commit();

        return redirect()
            ->route('driver-salary.index', ['period' => $period->format('Y-m')])
            ->with('success', 'Payroll berhasil dihitung ulang (paid dikunci).');

    } catch (\Throwable $e) {
        DB::rollBack();
        \Log::error('Recalc payroll error: '.$e->getMessage());

        return back()->with('error', 'Gagal recalculate payroll.');
    }
}


    /**
     * Pay payroll (pelunasan hutang gaji):
     * - update status jadi paid
     * - payment_date = tanggal akhir bulan periode gaji
     * - jurnal: Dr Hutang Gaji / Cr Kas
     */
    public function pay(Request $request, DriverSalary $salary)
    {
        // kalau sudah paid, hentikan
        if ($salary->status === 'paid') {
            return redirect()->back()->with('error', 'Gaji untuk periode ini sudah paid.');
        }

        // Ambil tanggal periode dari field period (disimpan sebagai awal bulan),
        // lalu jadikan tanggal akhir bulan sebagai payment_date.
        $periodDate = $salary->period instanceof Carbon
            ? $salary->period->copy()->startOfMonth()
            : Carbon::parse($salary->period)->startOfMonth();

        $paymentDate  = $periodDate->copy()->endOfMonth();       // ⬅️ Tanggal akhir bulan periode
        $periodLabel  = $periodDate->format('Y-m');
        $driverName   = optional($salary->driver)->name ?? 'Driver '.$salary->driver_id;
        $amount       = (float) $salary->total_salary;

        DB::transaction(function () use ($salary, $paymentDate, $periodLabel, $driverName, $amount) {

            // update status + payment_date = akhir bulan periode
            $salary->update([
                'status'       => 'paid',
                'payment_date' => $paymentDate,  // ⬅️ bukan now()
            ]);

            $cashAccount    = Account::where('code', '1101')->firstOrFail(); // Kas
            $payableAccount = Account::where('code', '2201')->firstOrFail(); // Hutang Gaji Driver

            // Cegah double jurnal payment
            $exists = JournalEntry::where('reference_type', 'driver_salary_payment')
                ->where('reference_id', $salary->id)
                ->exists();

            if ($exists) {
                return;
            }

            $description = "Pembayaran gaji driver {$driverName} periode {$periodLabel}";

            $entry = JournalEntry::create([
                'date'           => $paymentDate->toDateString(), // ⬅️ tanggal jurnal = akhir bulan periode
                'description'    => $description,
                'reference_type' => 'driver_salary_payment',
                'reference_id'   => $salary->id,
            ]);

            // Dr Hutang Gaji Driver
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $payableAccount->id,
                'debit'            => $amount,
                'credit'           => 0,
            ]);

            // Cr Kas
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $cashAccount->id,
                'debit'            => 0,
                'credit'           => $amount,
            ]);
        });

        $periodForRoute = $periodDate->format('Y-m');

        return redirect()
            ->route('driver-salary.index', ['period' => $periodForRoute])
            ->with('success', 'Gaji berhasil ditandai paid & jurnal pelunasan hutang tercatat.');
    }
}
