@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header --}}
  <x-page-header title="Services" add-label="+ Service" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
      @if($services->count() > 0)
      <table class="w-full text-sm text-left text-gray-700 border-collapse">
        <thead class="bg-[#0B3B91] text-white">
          <tr>
            <th class="py-2 px-3 rounded-tl-lg">#</th>
            <th class="py-2 px-3">Code</th>
            <th class="py-2 px-3">Name</th>
            <th class="py-2 px-3">Description</th>
            <th class="py-2 px-3 rounded-tr-lg">Default Price</th>
          </tr>
        </thead>
        <tbody>
          @foreach($services as $index => $service)
          <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="py-2 px-3">{{ $index + 1 }}</td>
            <td class="py-2 px-3 font-medium">{{ $service->code }}</td>
            <td class="py-2 px-3">{{ $service->name }}</td>
            <td class="py-2 px-3">{{ $service->description ?? '-' }}</td>
            <td class="py-2 px-3">
              Rp {{ number_format($service->default_price, 0, ',', '.') }}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-4">
        {{ $services->links() }}
      </div>
      @else
        <p class="text-gray-600">Belum ada data service.</p>
      @endif
    </div>
  </x-page-header>

  {{-- Event buka modal --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create Service --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">
    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale class="relative z-10 w-full max-w-2xl bg-white rounded-xl shadow-2xl">
      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New Service</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

      <form action="{{ route('services.store') }}" method="POST" class="px-6 py-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          {{-- code --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Service Code</label>
            <input type="text" name="code" value="{{ old('code') }}"
                   placeholder="Enter service code"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          {{-- name --}}
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Service Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Enter service name"
                   class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
        </div>

        {{-- description --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
          <textarea name="description" rows="3" placeholder="Enter service description"
                    class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">{{ old('description') }}</textarea>
          @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- default_price --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Default Price</label>
          <input type="number" name="default_price" value="{{ old('default_price') }}"
                 placeholder="Enter default price"
                 class="w-full bg-gray-100 text-gray-700 placeholder-gray-500 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('default_price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button"
                  class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                  @click="openCreate=false">Cancel</button>
          <button type="submit"
                  class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white font-medium hover:bg-[#092E6E]">Create Service</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
