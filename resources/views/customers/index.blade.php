@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header: minta tombol kirim event 'open-create' --}}
  <x-page-header title="Customers" add-label="+ Customer" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
    @if ($customers->count() > 0)
      <table class="w-full text-sm text-left text-gray-700 border-collapse">
  <thead class="bg-[#0B3B91] text-white">
    <tr>
      <th class="py-2 px-3 rounded-tl-lg">#</th>
      <th class="py-2 px-3">Name</th>
      <th class="py-2 px-3">Email</th>
      <th class="py-2 px-3">Phone</th>
      <th class="py-2 px-3">Company</th>
      <th class="py-2 px-3 rounded-tr-lg">Address</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($customers as $index => $customer)
      <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="py-2 px-3">{{ $index + 1 }}</td>
        <td class="py-2 px-3 font-medium">{{ $customer->name }}</td>
        <td class="py-2 px-3">{{ $customer->email }}</td>
        <td class="py-2 px-3">{{ $customer->phone }}</td>
        <td class="py-2 px-3">{{ $customer->company ?? '-' }}</td>
        <td class="py-2 px-3">{{ $customer->address ?? '-' }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
    @else
      <p class="text-gray-600">Belum ada data customer.</p>
    @endif
  </div>
  </x-page-header>

  {{-- Dengarkan event dari header --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create Customer --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-2xl bg-white rounded-xl shadow-2xl">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New Customer</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

  <form action="{{ route('customers.store') }}" method="POST" class="px-6 py-5 space-y-5">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

      {{-- Customer Name --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Customer Name</label>
        <input type="text" name="name"
              placeholder="Enter customer name"
              class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
      </div>

      {{-- Email --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
        <input type="email" name="email"
              placeholder="Enter email address"
              class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
      </div>

      {{-- Phone --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
        <input type="text" name="phone"
              placeholder="Enter phone number"
              class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
      </div>

      {{-- Company --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Company (optional)</label>
        <input type="text" name="company"
              placeholder="Enter company name"
              class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
      </div>
    </div>

    {{-- Address --}}
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
      <textarea name="address" rows="3"
                placeholder="Enter full address"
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
        Create Customer
      </button>
    </div>
  </form>


    </div>
  </div>
</div>
@endsection
