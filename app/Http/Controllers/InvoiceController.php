<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalDetail;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
    $q = Invoice::with(['customer', 'order'])->orderBy('order_id','desc');

    if ($request->filled('status') && $request->status !== 'all') {
        $q->where('status', $request->status);
    }

    $invoices = $q->paginate(15);

    return view('invoices.index', compact('invoices'));
    }

    // placeholder routes used by buttons
    public function postInvoice(Invoice $invoice)
    {
    DB::transaction(function () use ($invoice) {

        // 1. Kalau sudah posted/paid, jangan bikin jurnal lagi
        if (in_array($invoice->status, ['posted', 'paid'])) {
            return;
        }

        // 2. Update status ke posted
        $invoice->update(['status' => 'posted']);

        // 3. Cek apakah jurnal untuk invoice ini sudah pernah dibuat
        $entryExists = JournalEntry::where('reference_type', 'invoice')
            ->where('reference_id', $invoice->id)
            ->exists();

        if ($entryExists) {
            // Sudah pernah dibuat jurnal AR/Revenue, jangan dobel
            return;
        }

        // 4. Ambil akun Piutang & Pendapatan
        $arAccount  = Account::where('code', '1201')->firstOrFail(); // Piutang Usaha
        $revAccount = Account::where('code', '4101')->firstOrFail(); // Pendapatan Pengiriman

        // 5. Buat header jurnal
        $entry = JournalEntry::create([
            'date'           => $invoice->invoice_date ?? now()->toDateString(),
            'description'    => 'Invoice Posted #'.$invoice->id,
            'reference_type' => 'invoice',
            'reference_id'   => $invoice->id,
        ]);

        $amount = (float) $invoice->total_amount;

        // 6. Debit Piutang Usaha
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $arAccount->id,
            'debit'            => $amount,
            'credit'           => 0,
        ]);

        // 7. Kredit Pendapatan Pengiriman
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $revAccount->id,
            'debit'            => 0,
            'credit'           => $amount,
        ]);
    });

    // Tetap support AJAX seperti sebelumnya
    if (request()->ajax()) {
        return response()->json([
            'success'    => true,
            'invoice_id' => $invoice->id,
        ]);
    }

    return back()->with('success', 'Invoice posted & jurnal piutang/pendapatan tercatat.');
    }

    public function markAsPaid(Invoice $invoice)
    {
    DB::transaction(function () use ($invoice) {

        // Jika sudah paid, jangan buat jurnal lagi
        if ($invoice->status === 'paid') {
            return;
        }

        // Update status invoice
        $invoice->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        // Cek apakah jurnal pembayaran sudah pernah dibuat
        $exists = JournalEntry::where('reference_type', 'invoice_payment')
            ->where('reference_id', $invoice->id)
            ->exists();

        if ($exists) {
            return; // cegah double journal
        }

        // Ambil akun Kas & Piutang
        $cashAccount = Account::where('code', '1101')->firstOrFail();
        $arAccount   = Account::where('code', '1201')->firstOrFail();

        $amount = (float) $invoice->total_amount;

        // Buat header jurnal pembayaran
        $entry = JournalEntry::create([
            'date'           => $invoice->paid_at,
            'description'    => 'Pembayaran Invoice #'.$invoice->id,
            'reference_type' => 'invoice_payment',
            'reference_id'   => $invoice->id,
        ]);

        // Debit Kas
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $cashAccount->id,
            'debit'            => $amount,
            'credit'           => 0,
        ]);

        // Kredit Piutang Usaha
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $arAccount->id,
            'debit'            => 0,
            'credit'           => $amount,
        ]);
    });

    // AJAX support tetap jalan
    if (request()->ajax()) {
        return response()->json([
            'success'    => true,
            'invoice_id' => $invoice->id
        ]);
    }

    return back()->with('success', 'Invoice berhasil ditandai sebagai paid & jurnal kas masuk tercatat.');
    }

    public function payInvoice(Request $request, Invoice $invoice)
    {
    $request->validate([
        'payment_proof' => 'required|mimes:jpg,jpeg,png,pdf|max:5120',
        'note' => 'nullable|string|max:255',
    ]);

    $path = $request->file('payment_proof')->store('payments', 'public');

    $invoice->update([
        'payment_proof' => $path,
        'payment_note' => $request->note,
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    return redirect()->route('invoices.index')->with('success', 'Invoice berhasil ditandai sebagai paid dan bukti diupload.');
    }
}
