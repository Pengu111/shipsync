@extends('layouts.app')

@section('title', 'Laporan Perubahan Ekuitas')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

  <x-page-header title="Laporan Perubahan Ekuitas" />

  <form method="GET" class="flex items-center gap-3 mb-4"
        action="{{ route('reports.equity_changes') }}">
    <label class="text-sm">Periode</label>
    <input type="month" name="period" value="{{ $periodInput }}"
           class="border rounded px-2 py-1 text-sm">
    <button class="bg-[#0B3B91] text-white px-3 py-1 rounded text-sm">
      Tampilkan
    </button>
    <button onclick="window.print()"
            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
        Print
    </button>
    <a href="{{ route('reports.equity_changes.pdf', ['period' => $periodInput]) }}"
     class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
    Download PDF
    </a>
  </form>

  <div class="bg-white rounded-xl shadow p-4 mb-4">
    <table class="w-full text-sm">
      <tr>
        <td class="py-2 font-semibold">Modal Awal</td>
        <td class="py-2 text-right">{{ number_format($modalAwal, 2, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="py-2 font-semibold">Tambahan Modal</td>
        <td class="py-2 text-right">{{ number_format($modalTambah, 2, ',', '.') }}</td>
      </tr>
      <tr>
        <td class="py-2 font-semibold">Laba / Rugi Tahun Berjalan</td>
        <td class="py-2 text-right">{{ number_format($labaBerjalan, 2, ',', '.') }}</td>
      </tr>
      <tr class="border-t font-bold">
        <td class="py-2">Modal Akhir</td>
        <td class="py-2 text-right">{{ number_format($modalAkhir, 2, ',', '.') }}</td>
      </tr>
    </table>
  </div>
</div>
@endsection
