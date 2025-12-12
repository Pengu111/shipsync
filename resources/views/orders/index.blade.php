@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div x-data="{ openUpload:false, selectedOrder:null }">

  {{-- Header --}}
  <x-page-header title="Orders" add-label="+ Order" add-route="orders.create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
      @if($orders->count() > 0)
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-700 border-collapse" style="border-spacing: 0;">
          <thead>
            <tr class="bg-[#0B3B91] text-white">
              <th class="py-3 px-4 rounded-tl-lg">Order Code</th>
              <th class="py-3 px-4">Date</th>
              <th class="py-3 px-4">Customer</th>
              <th class="py-3 px-4">Pickup</th>
              <th class="py-3 px-4">Delivery</th>
              <th class="py-3 px-4 text-center">KM</th>
              <th class="py-3 px-4">Service</th>
              <th class="py-3 px-4 text-center">Status</th>
              <th class="py-3 px-4 text-center rounded-tr-lg">Actions</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y" style="border-top: 1px solid rgba(11,59,145,0.08);">
            @foreach($orders as $order)
            <tr class="hover:bg-gray-50 border-b border-gray-200">
              {{-- Order code --}}
              <td class="py-3 px-4 font-medium text-[#0B3B91]">
                {{ $order->order_code }}
              </td>

              {{-- Order date --}}
              <td class="py-3 px-4">
                {{ \Carbon\Carbon::parse($order->order_date)->format('Y-m-d') }}
              </td>

              {{-- Customer --}}
              <td class="py-3 px-4">
                {{ optional($order->customer)->name ?? '-' }}
              </td>

              {{-- Pickup & Delivery --}}
              <td class="py-3 px-4">{{ $order->pickup_location }}</td>
              <td class="py-3 px-4">{{ $order->delivery_location }}</td>

              {{-- KM --}}
              <td class="py-3 px-4 text-center">
                {{ number_format((float)$order->km, 0) }} km
              </td>

              {{-- Service --}}
              <td class="py-3 px-4">{{ optional($order->service)->name ?? '-' }}</td>

              {{-- STATUS --}}
              <td class="py-3 px-4 text-center">
                @if(($order->status ?? 'on_process') === 'done')
                  <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Done</span>
                @else
                  <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">On Process</span>
                @endif
              </td>

              {{-- ACTION --}}
              <td class="py-3 px-4 text-center">
                @if(($order->status ?? 'on_process') === 'on_process')
                  {{-- Tombol Mark Done --}}
                  <button 
                    @click="openUpload=true; selectedOrder={{ $order->id }}"
                    class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                    Mark Done
                  </button>
                @else
                  {{-- Tombol View POD --}}
                  @if(optional($order->pod)->pod_path)
                    <a href="{{ asset('storage/' . $order->pod->pod_path) }}" target="_blank"
                      class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                      View POD
                    </a>
                  @else
                    <span class="text-gray-400 text-sm italic">No POD</span>
                  @endif
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        {{ $orders->links() }}
      </div>

      @else
        <p class="text-gray-600">Belum ada data order.</p>
      @endif
    </div>
  </x-page-header>

  {{-- MODAL UPLOAD POD --}}
  <div 
    x-show="openUpload" 
    x-cloak 
    x-transition.opacity 
    class="fixed inset-0 z-50 flex items-center justify-center"
    @keydown.escape.window="openUpload=false">

    <div class="absolute inset-0 bg-black/40" @click="openUpload=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-md bg-white rounded-xl shadow-2xl border border-gray-100">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold text-gray-800">Upload POD</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openUpload=false">✕</button>
      </div>

      <form 
        x-bind:action="`/orders/${selectedOrder}/pod`" 
        method="POST" 
        enctype="multipart/form-data"
        class="px-6 py-5 space-y-5">
        @csrf

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Select POD File</label>
          <input 
            type="file" 
            name="pod_file" 
            accept=".jpg,.jpeg,.png,.pdf" 
            required
            class="w-full bg-gray-100 rounded-lg p-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          <p class="text-xs text-gray-500 mt-1">Accepted: JPG, PNG, or PDF (max 5MB)</p>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button 
            type="button" 
            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
            @click="openUpload=false">
            Cancel
          </button>
          <button 
            type="submit" 
            class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E]">
            Upload POD
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
