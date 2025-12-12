@extends('layouts.app')

@section('title', 'Kas Manual')

@section('content')
<div class="max-w-md mx-auto mt-6 bg-white p-4 rounded-lg shadow">

  <h1 class="text-lg font-semibold mb-4">Kas Manual</h1>

  @if(session('success'))
      <div class="mb-3 p-2 bg-green-100 text-green-800 rounded">
          {{ session('success') }}
      </div>
  @endif

  <form action="{{ route('cash.store') }}" method="POST">
    @csrf

    {{-- Jenis Transaksi --}}
    <div class="mb-3">
      <label class="block text-sm font-medium mb-1">Jenis Transaksi</label>
      <select name="type" class="w-full border rounded px-3 py-2">
        <option value="in" {{ old('type') === 'out' ? '' : 'selected' }}>Kas Masuk</option>
        <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>Kas Keluar (Prive)</option>
      </select>
      @error('type')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium mb-1">Tanggal</label>
      <input type="date" name="date"
             value="{{ old('date', date('Y-m-d')) }}"
             class="w-full border rounded px-3 py-2">
      @error('date')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium mb-1">Jumlah Kas</label>
      <input type="number" name="amount" step="0.01"
             value="{{ old('amount') }}"
             class="w-full border rounded px-3 py-2"
             placeholder="cth: 1000000">
      @error('amount')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
      @enderror
    </div>

    <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
      Simpan
    </button>
  </form>

</div>
@endsection
