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
            'category'     => 'required|in:Fuel,Servis_Ringan,Washing,Ban,Ganti_Sparepart,Lainnya',
            'amount'       => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description'  => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($data) {

            // 1) Simpan expense
            $expense = Expense::create($data);

            // 2) Semua expense diarahkan ke Beban Maintenance (5401)
            $accountCode = $this->getExpenseAccountByCategory($expense->category);
            $expenseAccount = Account::where('code', $accountCode)->firstOrFail(); // 5401

            // 3) Akun kas
            $cashAccount = Account::where('code', '1101')->firstOrFail(); // Kas

            // 4) Jurnal header
            $entry = JournalEntry::create([
                'date'           => $expense->expense_date,
                'description'    => ($expense->description ?: 'Expense: '.$expense->category).' #'.$expense->id,
                'reference_type' => 'expense',
                'reference_id'   => $expense->id,
            ]);

            // 5) Debit Beban Maintenance
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $expenseAccount->id,
                'debit'            => (float) $expense->amount,
                'credit'           => 0,
            ]);

            // 6) Kredit Kas
            JournalDetail::create([
                'journal_entry_id' => $entry->id,
                'account_id'       => $cashAccount->id,
                'debit'            => 0,
                'credit'           => (float) $expense->amount,
            ]);
        });

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Expense berhasil dibuat dan jurnal otomatis tercatat (Dr 5401 / Cr 1101).');
    }

    /**
     * Semua kategori expense diarahkan ke 5401 (Beban Maintenance)
     */
    private function getExpenseAccountByCategory(string $category): string
    {
        return '5401';
    }
}
