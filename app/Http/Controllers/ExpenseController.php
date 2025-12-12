<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest()->get();
        return view('expenses.index', compact('expenses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
    'category' => 'required|in:Fuel,Servis_Ringan,Washing,Ban,Ganti_Sparepart,Lainnya',
    'amount' => 'required|numeric',
    'expense_date' => 'required|date',
    'description' => 'nullable|string',
    ]);
    
    DB::transaction(function () use ($data) {

        // 1. Simpan expense
        $expense = Expense::create($data);

        // 2. Tentukan akun beban
        $accountCode = $this->getExpenseAccountByCategory($expense->category);

        if (!$accountCode) {
            throw new \Exception("Kategori expense tidak diketahui: " . $expense->category);
        }

        $expenseAccount = Account::where('code', $accountCode)->firstOrFail();

        // 3. Ambil akun kas
        $cashAccount = Account::where('code', '1101')->firstOrFail(); // Kas

        // 4. Buat jurnal header
        $entry = JournalEntry::create([
            'date'           => $expense->expense_date,
            'description'    => 'Expense: ' . $expense->category . ' #' . $expense->id,
            'reference_type' => 'expense',
            'reference_id'   => $expense->id,
        ]);

        // 5. Debit akun beban
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $expenseAccount->id,
            'debit'            => $expense->amount,
            'credit'           => 0,
        ]);

        // 6. Kredit Kas
        JournalDetail::create([
            'journal_entry_id' => $entry->id,
            'account_id'       => $cashAccount->id,
            'debit'            => 0,
            'credit'           => $expense->amount,
        ]);
    });

    return redirect()
        ->route('expenses.index')
        ->with('success', 'Expense berhasil dibuat dan jurnal otomatis tercatat.');
    }
}