@extends('layouts.app')

@section('title', 'Drivers')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header --}}
  <x-page-header title="Drivers" add-label="+ Driver" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
      @if($drivers->count() > 0)
      <table class="w-full text-sm text-left text-gray-700 border-collapse">
        <thead class="bg-[#0B3B91] text-white">
          <tr>
            <th class="py-2 px-3 rounded-tl-lg">#</th>
            <th class="py-2 px-3">Name</th>
            <th class="py-2 px-3">Phone Number</th>
            <th class="py-2 px-3">Address</th>
            <th class="py-2 px-3">Monthly Salary</th>
            <th class="py-2 px-3">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($drivers as $index => $driver)
          <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="py-2 px-3">{{ $index + 1 }}</td>
            <td class="py-2 px-3 font-medium">{{ $driver->name }}</td>
            <td class="py-2 px-3">{{ $driver->phone }}</td>
            <td class="py-2 px-3">{{ $driver->address }}</td>
            <td class="py-2 px-3">
              Rp {{ number_format($driver->base_salary, 0, ',', '.') }}
            </td>
            <td class="py-2 px-3">
              @if($driver->is_active)
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Active</span>
              @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">Inactive</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-4">
        {{ $drivers->links() }}
      </div>
      @else
        <p class="text-gray-600">Belum ada data driver.</p>
      @endif
    </div>
  </x-page-header>

  {{-- Buka modal tambah driver --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create Driver --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-2xl bg-white rounded-xl shadow-2xl">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New Driver</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

      <form action="{{ route('drivers.store') }}" method="POST" class="px-6 py-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          {{-- name --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Driver Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Enter driver name"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- phone --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   placeholder="Enter phone number"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('phone') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- license_no --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">License Number</label>
            <input type="text" name="license_no" value="{{ old('license_no') }}"
                   placeholder="Enter driver license number"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('license_no') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- base_salary --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Base Salary</label>
            <input type="number" name="base_salary" value="{{ old('base_salary') }}"
                   placeholder="Enter base salary"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('base_salary') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        {{-- address --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Address</label>
          <textarea name="address" rows="3"
                    placeholder="Enter full address"
                    class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">{{ old('address') }}</textarea>
          @error('address') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- is_active --}}
        <div class="flex items-center">
          <input type="hidden" name="is_active" value="0">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}
                 class="h-4 w-4 text-[#0B3B91] border-gray-300 rounded focus:ring-[#0B3B91]">
          <label class="ml-2 text-sm font-semibold text-gray-700">Active Driver</label>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button"
                  class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                  @click="openCreate=false">Cancel</button>
          <button type="submit"
                  class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E]">Create Driver</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
