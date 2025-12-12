@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="p-4 max-w-4xl mx-auto">

  <x-page-header title="Laporan Laba Rugi" />
  

  {{-- Filter Periode --}}
  <form method="GET" action="{{ route('reports.profit_loss') }}" class="mb-4 flex items-center gap-3">
    <label class="text-sm">Periode</label>
    <input type="month" name="period"
           value="{{ $periodInput }}"
           class="border rounded px-2 py-1 text-sm">
    <button class="bg-[#0B3B91] text-white px-3 py-1 rounded text-sm">
      Tampilkan
    </button>
    <button onclick="window.print()"
            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
        Print
    </button>
    <a href="{{ route('reports.profit-loss.pdf', ['period' => $periodInput]) }}"
     class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
    Download PDF
  </a>
  </form>
  

  {{-- Pendapatan --}}
  <div class="bg-white rounded-lg shadow p-4 mb-4">
    <h2 class="font-semibold mb-2">Pendapatan</h2>
    <table class="w-full text-sm">
      @foreach ($revenues as $row)
        <tr>
          <td class="py-1">{{ $row->code }} - {{ $row->name }}</td>
          <td class="py-1 text-right">
            {{ number_format($row->amount, 2, ',', '.') }}
          </td>
        </tr>
      @endforeach
      <tr class="font-semibold border-t">
        <td class="py-1">Total Pendapatan</td>
        <td class="py-1 text-right">
          {{ number_format($totalRevenue, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- Beban --}}
  <div class="bg-white rounded-lg shadow p-4 mb-4">
    <h2 class="font-semibold mb-2">Beban</h2>
    <table class="w-full text-sm">
      @foreach ($expenses as $row)
        <tr>
          <td class="py-1">{{ $row->code }} - {{ $row->name }}</td>
          <td class="py-1 text-right">
            {{ number_format($row->amount, 2, ',', '.') }}
          </td>
        </tr>
      @endforeach
      <tr class="font-semibold border-t">
        <td class="py-1">Total Beban</td>
        <td class="py-1 text-right">
          {{ number_format($totalExpense, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- Laba / Rugi Bersih --}}
  <div class="bg-white rounded-lg shadow p-4">
    <table class="w-full text-sm font-semibold">
      <tr>
        <td class="py-1">Laba / Rugi Bersih</td>
        <td class="py-1 text-right">
          {{ number_format($netProfit, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

</div>
@endsection
