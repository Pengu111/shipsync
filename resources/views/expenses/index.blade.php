@extends('layouts.app')

@section('title', 'Expenses')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header: minta tombol kirim event 'open-create' --}}
  <x-page-header title="Expenses" add-label="+ Expense" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
    @if ($expenses->count() > 0)
      <table class="w-full text-sm text-left text-gray-700 border-collapse">
        <thead class="bg-[#0B3B91] text-white">
          <tr>
            <th class="py-2 px-3 rounded-tl-lg">#</th>
            <th class="py-2 px-3">Date</th>
            <th class="py-2 px-3">Category</th>
            <th class="py-2 px-3">Amount</th>
            <th class="py-2 px-3 rounded-tr-lg">Description</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($expenses as $index => $exp)
            <tr class="border-b border-gray-200 hover:bg-gray-50">
              <td class="py-2 px-3">{{ $index + 1 }}</td>
              <td class="py-2 px-3 font-medium">{{ \Carbon\Carbon::parse($exp->expense_date)->format('Y-m-d') }}</td>
              <td class="py-2 px-3">{{ $exp->category }}</td>
              <td class="py-2 px-3">Rp {{ number_format($exp->amount,0,',','.') }}</td>
              <td class="py-2 px-3">{{ $exp->description ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-gray-600">Belum ada data expense.</p>
    @endif
    </div>
  </x-page-header>

  {{-- Dengarkan event dari header --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create Expense --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-2xl bg-white rounded-xl shadow-2xl">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New Expense</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

      <form action="{{ route('expenses.store') }}" method="POST" class="px-6 py-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          {{-- Category --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Category</label>
              <select name="category" required
              class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
                <option value="Fuel">Fuel</option>
                <option value="Servis_Ringan">Servis Ringan</option>
                <option value="Washing">Washing</option>
                <option value="Ban">Ban</option>
                <option value="Ganti_Sparepart">Ganti Sparepart</option>
                <option value="Lainnya">Lainnya</option>
              </select>
          </div>

          {{-- Amount --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Amount (Rp)</label>
            <input type="number" name="amount" step="0.01" required
                   placeholder="Enter amount"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          </div>

          {{-- Expense Date --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Expense Date</label>
            <input type="date" name="expense_date" required
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          </div>

          {{-- (kosong slot agar grid balance) --}}
          <div></div>
        </div>

        {{-- Description --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
          <textarea name="description" rows="3"
                    placeholder="Enter description (optional)"
                    class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition"></textarea>
        </div>

        {{-- Footer Buttons --}}
        <div class="flex justify-end gap-3 pt-2">
          <button type="button"
                  class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                  @click="openCreate=false">
            Cancel
          </button>
          <button type="submit"
                  class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E]">
            Create Expense
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
