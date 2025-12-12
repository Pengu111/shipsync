<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\PodOrder;
use App\Models\DriverSalary;
use App\Models\Driver;
use Carbon\Carbon;

class PodOrderController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // Cegah reupload jika sudah ada POD
        if ($order->pod()->exists()) {
            return redirect()->route('orders.index')
                ->with('error', 'POD sudah ada untuk order ini. Reupload tidak diperbolehkan.');
        }

        $validated = $request->validate([
            'pod_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $disk = 'public';
        $dir = 'pods/' . $order->order_code;
        $path = null;

        DB::beginTransaction();
        try {
            // 1. Simpan file POD
            $path = $request->file('pod_file')->store($dir, $disk);

            // 2. Simpan record POD
            PodOrder::create([
                'order_id'       => $order->id,
                'pod_path'       => $path,
                'pod_uploaded_at'=> now(),
            ]);

            // 3. Ubah status order menjadi done
            $order->update(['status' => 'done']);

            // 4. UPDATE PAYROLL DRIVER (opsi 2)
            $this->updateDriverSalaryForOrder($order);

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'POD berhasil diupload dan bonus driver diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            if ($path && Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }

            \Log::error("POD upload gagal untuk order {$order->id}: {$e->getMessage()}");

            return redirect()->route('orders.index')
                ->with('error', 'Gagal mengupload POD: ' . $e->getMessage());
        }
    }

    /**
     * Tambah km ke payroll driver untuk bulan yang bersangkutan.
     * (Opsi 2 — incremental update setiap kali Mark Done)
     */
    private function updateDriverSalaryForOrder(Order $order)
    {
        // Jika order tidak punya driver, abaikan
        if (!$order->driver_id) {
            return;
        }

        // Tentukan periode = tanggal 1 bulan order_date
        $period = Carbon::parse($order->order_date)->startOfMonth()->toDateString();

        // Lock baris salary agar aman jika banyak update bersamaan
        $salary = DriverSalary::where('driver_id', $order->driver_id)
            ->whereDate('period', $period)
            ->lockForUpdate()
            ->first();

        // Ambil data driver
        $driver = Driver::find($order->driver_id);
        $baseSalary = $driver ? (float)$driver->base_salary : 0;

        // Rate default 300 jika salary belum ada
        $ratePerKm = $salary ? (float)$salary->rate_per_km : 300;

        if ($salary) {
            // Jika salary sudah ada → tambah km
            $newKm = (float)$salary->total_km + (float)$order->km;
            $bonus = $newKm * $ratePerKm;
            $total = $baseSalary + $bonus;

            $salary->update([
                'total_km'     => $newKm,
                'bonus'        => $bonus,
                'total_salary' => $total,
            ]);
        } else {
            // Jika belum ada salary → buat baru
            $totalKm = (float)$order->km;
            $bonus   = $totalKm * $ratePerKm;
            $total   = $baseSalary + $bonus;

            DriverSalary::create([
                'driver_id'    => $order->driver_id,
                'period'       => $period,
                'base_salary'  => $baseSalary,
                'total_km'     => $totalKm,
                'rate_per_km'  => $ratePerKm,
                'bonus'        => $bonus,
                'total_salary' => $total,
                'status'       => 'unpaid',
            ]);
        }
    }
}
