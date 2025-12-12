<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\Service;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalDetail;
use Illuminate\Support\Facades\DB;

class TruckController extends Controller
{
    // Tampilkan daftar truck + data service untuk form create
    public function index()
    {
        // latest() = ORDER BY created_at DESC secara otomatis
        $trucks = Truck::with('service')
            ->latest() // ini setara dengan orderBy('created_at', 'desc')
            ->paginate(15);

        $services = Service::orderBy('name')->get();

        return view('trucks.index', compact('trucks', 'services'));
    }

    // Simpan data truck baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'plate_number' => 'required|string|max:50|unique:trucks,plate_number',
            'type' => 'nullable|string|max:100',
            'service_code' => 'nullable|string|exists:services,code',
            'buying_price' => 'nullable|numeric',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        ]);
        
        DB::transaction(function () use ($data) {

        // 1. Simpan truk dulu
        $truck = Truck::create($data);

        // 2. Kalau buying_price diisi, buat jurnal aset
        if (!empty($truck->buying_price) && $truck->buying_price > 0) {

            // ambil akun Truk & Kas
            $truckAccount = Account::where('code', '1301')->firstOrFail(); // Truk
            $modalAccount = Account::where('code', '3101')->firstOrFail(); //Modal

            // header jurnal
            $entry = JournalEntry::create([
                'date'           => now()->toDateString(), // boleh diganti ke field tanggal beli kalau nanti ada
                'description'    => 'Input Aset Truck ' . $truck->name . ' ' . $truck->plate_number,
                'reference_type' => 'truck',
                'reference_id'   => $truck->id,
            ]);

            // Debit aset Truk
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $truckAccount->id,
                'debit'            => $truck->buying_price,
                'credit'           => 0,
            ]);

            // Kredit Kas
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $modalAccount->id,
                'debit'            => 0,
                'credit'           => $truck->buying_price,
            ]);
        }
    });
    return redirect()->route('trucks.index')->with('success', 'Truck berhasil ditambahkan.');
    }

    // Hapus truck
    public function destroy(Truck $truck)
    {
        $truck->delete();
        return redirect()->route('trucks.index')->with('success', 'Truck berhasil dihapus.');
    }
}
