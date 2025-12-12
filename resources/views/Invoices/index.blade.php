@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div x-data="{ openPay:false, selectedInvoice:null }" class="max-w-6xl mx-auto py-6">

  {{-- HEADER --}}
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-semibold">Invoice List</h2>

    <div class="flex items-center gap-3">
      <div x-data="{ open:false }" class="relative">
        <button @click="open = !open"
          class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white border shadow-sm">
          <span class="text-sm text-gray-700">All Status</span>
        </button>

        <div x-show="open" @click.away="open=false" x-cloak
          class="absolute right-0 mt-2 bg-white border rounded-lg shadow z-20 w-40">
          <a href="{{ route('invoices.index', ['status' => 'all']) }}"
            class="block px-4 py-2 text-sm hover:bg-gray-50">All Status</a>
          <a href="{{ route('invoices.index', ['status' => 'draft']) }}"
            class="block px-4 py-2 text-sm hover:bg-gray-50">Draft</a>
          <a href="{{ route('invoices.index', ['status' => 'posted']) }}"
            class="block px-4 py-2 text-sm hover:bg-gray-50">Posted</a>
          <a href="{{ route('invoices.index', ['status' => 'paid']) }}"
            class="block px-4 py-2 text-sm hover:bg-gray-50">Paid</a>
        </div>
      </div>
    </div>
  </div>

  {{-- FLASH MESSAGE --}}
  @if(session('success'))
  <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
    {{ session('success') }}
  </div>
  @endif

  {{-- TABLE --}}
  <div class="bg-white p-4 rounded-lg shadow-sm">
    <table class="w-full text-sm text-left text-gray-700 border-collapse">
      <thead class="bg-[#0B3B91] text-white">
        <tr>
          <th class="py-3 px-4">Invoice No</th>
          <th class="py-3 px-4">Order Code</th>
          <th class="py-3 px-4">Customer</th>
          <th class="py-3 px-4">Date</th>
          <th class="py-3 px-4 text-right">Total</th>
          <th class="py-3 px-4 text-center">Status</th>
          <th class="py-3 px-4 text-center">Actions</th>
        </tr>
      </thead>

      <tbody>
        @forelse($invoices as $invoice)
        <tr data-id="{{ $invoice->id }}" class="border-b border-gray-200 hover:bg-gray-50">
          <td class="py-3 px-4 font-medium">{{ $invoice->invoice_number }}</td>
          <td class="py-3 px-4">{{ $invoice->order->order_code ?? '-' }}</td>
          <td class="py-3 px-4">{{ $invoice->customer->name ?? '-' }}</td>
          <td class="py-3 px-4 text-gray-600">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</td>
          <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($invoice->total_amount,0,',','.') }}</td>

          <td class="py-3 px-4 text-center status-badge">
            @if($invoice->status === 'draft')
              <span class="inline-block px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">Draft</span>
            @elseif($invoice->status === 'posted')
              <span class="inline-block px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700">Posted</span>
            @elseif($invoice->status === 'paid')
              <span class="inline-block px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">Paid</span>
            @else
              <span class="inline-block px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">{{ $invoice->status }}</span>
            @endif
          </td>

          <td class="py-3 px-4 text-center action-buttons">
            <div class="flex items-center justify-center gap-2">
              {{-- POST (form POST biasa) --}}
              @if($invoice->status === 'draft')
                <form method="POST" action="{{ route('invoices.post', $invoice) }}">
                  @csrf
                  <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm">
                    Post
                  </button>
                </form>
              @endif

              {{-- MARK AS PAID (buka modal) --}}
              @if($invoice->status === 'posted')
                <button
                  @click="openPay = true; selectedInvoice = {{ $invoice->id }}"
                  class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-md text-sm">
                  Mark as Paid
                </button>
              @endif

              {{-- VIEW --}}
              @if($invoice->status === 'paid')
                <a href="{{ asset('storage/' . $invoice->payment_proof) }}" target="_blank"
                  class="bg-gray-100 border px-3 py-1 rounded-md text-sm hover:bg-gray-200">
                  View
                </a>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="px-6 py-10 text-center text-gray-500">No invoices found</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $invoices->withQueryString()->links() }}
  </div>

  {{-- PAY MODAL (inside same x-data scope) --}}
  <template x-if="openPay">
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl shadow-lg w-full max-w-md overflow-hidden">
        <div class="border-b border-gray-200 px-6 py-4 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-800">Upload Bukti Pembayaran</h3>
          <button @click="openPay=false; selectedInvoice=null" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>

        <form
          x-bind:action="`/invoices/${selectedInvoice}/pay`"
          method="POST"
          enctype="multipart/form-data"
          class="px-6 py-5 space-y-5">
          @csrf

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Bukti Pembayaran</label>
            <input
              type="file"
              name="payment_proof"
              accept=".jpg,.jpeg,.png,.pdf"
              required
              class="w-full bg-gray-100 rounded-lg p-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            <p class="text-xs text-gray-500 mt-1">Diterima: JPG, PNG, atau PDF (max 5MB)</p>
          </div>

          <div class="flex justify-end gap-3 pt-2 border-t border-gray-100 pt-4">
            <button type="button" @click="openPay=false; selectedInvoice=null"
              class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
              Batal
            </button>
            <button type="submit"
              class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E] transition">
              Upload & Mark Paid
            </button>
          </div>
        </form>
      </div>
    </div>
  </template>

</div>
@endsection
