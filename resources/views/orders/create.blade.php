{{-- resources/views/orders/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<div class="p-4 max-w-3xl mx-auto">
  <x-page-header title="Create Order" />
  <div class="bg-white shadow rounded-lg p-4 mt-4">
    <form action="{{ route('orders.store') }}" method="POST">
      @csrf

      <div class="grid grid-cols-1 gap-4">

        {{-- Order Date --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Order Date</label>
          <input type="date" name="order_date" value="{{ old('order_date', now()->format('Y-m-d')) }}" class="mt-1 block w-full border rounded px-3 py-2">
          @error('order_date') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- Customer --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Customer</label>
          <select name="customer_id" class="mt-1 block w-full border rounded px-3 py-2">
            <option value="">-- select customer --</option>
            @foreach($customers as $id => $name)
              <option value="{{ $id }}" {{ old('customer_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
          </select>
          @error('customer_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- Service --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Service</label>
          <select id="service_select" name="service_id" class="mt-1 block w-full border rounded px-3 py-2">
            <option value="">-- select service --</option>
            @foreach($services as $id => $name)
              <option value="{{ $id }}" {{ old('service_id') == $id ? 'selected' : '' }} data-price="{{ \App\Models\Service::find($id)->default_price ?? 0 }}">{{ $name }}</option>
            @endforeach
          </select>
          @error('service_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- DRIVER (Baru Ditambahkan) --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Driver</label>
          <select name="driver_id" class="mt-1 block w-full border rounded px-3 py-2">
            <option value="">-- select driver --</option>
            @foreach($drivers as $id => $name)
              <option value="{{ $id }}" {{ old('driver_id') == $id ? 'selected' : '' }}>
                {{ $name }}
              </option>
            @endforeach
          </select>
          @error('driver_id') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- Pickup --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Pickup Location</label>
          <input type="text" name="pickup_location" value="{{ old('pickup_location') }}" class="mt-1 block w-full border rounded px-3 py-2">
          @error('pickup_location') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- Delivery --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Delivery Location</label>
          <input type="text" name="delivery_location" value="{{ old('delivery_location') }}" class="mt-1 block w-full border rounded px-3 py-2">
          @error('delivery_location') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- KM --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">KM (kilometer)</label>
          <input id="km_input" type="number" name="km" step="0.01" value="{{ old('km') }}" class="mt-1 block w-full border rounded px-3 py-2">
          @error('km') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        {{-- Preview --}}
        <div class="mt-2 p-3 border rounded bg-gray-50">
          <div class="flex justify-between">
            <div>Price / km (preview)</div>
            <div id="price_per_km_preview">Rp 0</div>
          </div>
          <div class="flex justify-between mt-1">
            <div>Estimated Total (preview)</div>
            <div id="estimated_total_preview">Rp 0</div>
          </div>
        </div>

        {{-- Buttons --}}
        <div class="flex items-center justify-end space-x-2 mt-3">
          <a href="{{ route('orders.index') }}" class="px-4 py-2 border rounded">Back</a>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save Order</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- JS Preview --}}
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('service_select');
    const kmInput = document.getElementById('km_input');
    const pricePreview = document.getElementById('price_per_km_preview');
    const totalPreview = document.getElementById('estimated_total_preview');

    function fmt(n){
      return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updatePreview(){
      const selected = serviceSelect.options[serviceSelect.selectedIndex];
      const price = parseFloat(selected?.dataset?.price || 0);
      const km = parseFloat(kmInput.value || 0);
      pricePreview.textContent = fmt(Math.round(price));
      totalPreview.textContent = fmt(Math.round(price * km));
    }

    serviceSelect.addEventListener('change', updatePreview);
    kmInput.addEventListener('input', updatePreview);

    updatePreview();
  });
</script>
@endsection
