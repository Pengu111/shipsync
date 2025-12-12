@extends('layouts.app')

@section('title', 'Trucks')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header --}}
  <x-page-header title="Trucks" add-label="+ Truck" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
      @if($trucks->count() > 0)
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-700 border-collapse" style="border-spacing: 0;">
          <thead>
            <tr class="bg-[#0B3B91] text-white">
              <th class="py-3 px-4 rounded-tl-lg">#</th>
              <th class="py-3 px-4">Truck Name</th>
              <th class="py-3 px-4">Plate Number</th>
              <th class="py-3 px-4">Type</th>
              <th class="py-3 px-4">Service</th>
              <th class="py-3 px-4 text-right">Buying Price</th>
              <th class="py-3 px-4 text-center rounded-tr-lg">Year</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y" style="border-top: 1px solid rgba(11,59,145,0.08);">
            @foreach($trucks as $index => $truck)
            <tr class="hover:bg-gray-50 border-b border-gray-200">
              <td class="py-3 px-4">{{ $loop->iteration + ($trucks->currentPage()-1) * $trucks->perPage() }}</td>
              <td class="py-3 px-4 font-medium">{{ $truck->name }}</td>
              <td class="py-3 px-4">{{ $truck->plate_number }}</td>
              <td class="py-3 px-4">{{ $truck->type }}</td>
              <td class="py-3 px-4">
                {{ $truck->service_code }}
                @if($truck->service)
                  <span class="text-gray-500 text-xs">({{ $truck->service->name }})</span>
                @endif
              </td>
              <td class="py-3 px-4 text-right">
                Rp {{ number_format($truck->buying_price ?? 0, 0, ',', '.') }}
              </td>
              <td class="py-3 px-4 text-center">{{ $truck->year }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        {{ $trucks->links() }}
      </div>
      @else
        <p class="text-gray-600">Belum ada data truck.</p>
      @endif
    </div>
  </x-page-header>

  {{-- Buka modal tambah truck --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create Truck --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-2xl bg-white rounded-xl shadow-2xl border border-gray-100">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New Truck</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

      <form action="{{ route('trucks.store') }}" method="POST" class="px-6 py-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          {{-- Truck Name --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Truck Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Enter truck name"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- Plate Number --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Plate Number</label>
            <input type="text" name="plate_number" value="{{ old('plate_number') }}"
                   placeholder="Enter plate number"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('plate_number') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- Type --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Truck Type</label>
            <input type="text" name="type" value="{{ old('type') }}"
                   placeholder="Fuso / Tronton / Van"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('type') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- Service --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Service</label>
            <select name="service_code"
                    class="w-full bg-gray-100 text-gray-700 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
              <option value="">-- Select Service --</option>
              @foreach($services as $s)
                <option value="{{ $s->code }}" {{ old('service_code') == $s->code ? 'selected' : '' }}>
                  {{ $s->code }} — {{ $s->name }}
                </option>
              @endforeach
            </select>
            @error('service_code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        {{-- Price --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Price</label>
          <input type="number" name="buying_price" step="0.01" value="{{ old('buying_price') }}"
                 placeholder="Enter price"
                 class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('buying_price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Year --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Year</label>
          <input type="number" name="year" value="{{ old('year') }}"
                 placeholder="Enter truck year"
                 class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('year') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button"
                  class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                  @click="openCreate=false">Cancel</button>
          <button type="submit"
                  class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E]">Create Truck</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
