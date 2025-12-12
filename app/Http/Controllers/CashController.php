<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JournalEntry;
use App\Models\JournalDetail;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class CashController extends Controller
{
    public function index()
    {
        return view('cash.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date'   => 'required|date',
            'amount' => 'required|numeric|min:0',
            'type'   => 'required|in:in,out',   // in = kas masuk, out = kas keluar (prive)
        ]);

        DB::transaction(function () use ($data) {

            $cash  = Account::where('code', '1101')->firstOrFail();   // Kas
            $modal = Account::where('code', '3101')->firstOrFail();   // Modal Pemilik

            // Tentukan deskripsi
            $description = $data['type'] === 'in'
                ? 'Kas Masuk (Manual)'
                : 'Kas Keluar (Prive)';

            // Create Journal Header
            $entry = JournalEntry::create([
                'date'           => $data['date'],
                'description'    => $description,
                'reference_type' => 'cash_manual',
                'reference_id'   => null,
            ]);

            if ($data['type'] === 'in') {
                // ============================
                // Kas MASUK
                // ============================

                // Debit Kas
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $cash->id,
                    'debit'            => $data['amount'],
                    'credit'           => 0,
                ]);

                // Kredit Modal
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $modal->id,
                    'debit'            => 0,
                    'credit'           => $data['amount'],
                ]);

            } else {
                // ============================
                // Kas KELUAR (PRIVE)
                // ============================

                // Debit Modal
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $modal->id,
                    'debit'            => $data['amount'],
                    'credit'           => 0,
                ]);

                // Kredit Kas
                JournalDetail::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $cash->id,
                    'debit'            => 0,
                    'credit'           => $data['amount'],
                ]);
            }
        });

        return redirect()
            ->route('cash.index')
            ->with('success', $data['type'] === 'in'
                ? 'Kas Masuk berhasil disimpan.'
                : 'Kas Keluar (Prive) berhasil disimpan.');
    }
}
