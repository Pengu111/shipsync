@extends('layouts.app')

@section('title', 'Posisi Keuangan')

@section('content')
<div class="p-6 max-w-4xl mx-auto">

  <x-page-header title="Laporan Posisi Keuangan" />

  {{-- Filter Periode --}}
  <form method="GET" action="{{ route('reports.balance_sheet') }}"
        class="flex items-center gap-3 mb-4">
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
    <a href="{{ route('reports.balance-sheet.pdf', ['period' => $periodInput]) }}"
     class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
    Download PDF
    </a>
  </form>

  <p class="text-sm text-gray-600 mb-4">
    Posisi keuangan per
    <strong>{{ $cutoff->format('d M Y') }}</strong>
  </p>

  {{-- ================================ --}}
  {{--            ASET                 --}}
  {{-- ================================ --}}
  <div class="bg-white rounded-xl shadow p-4 mb-4">
    <h2 class="font-semibold text-lg mb-2">Aset</h2>

    <table class="w-full text-sm">
      @foreach ($assets as $row)
        @if ($row->balance != 0)
        <tr>
          <td class="py-1">{{ $row->code }} - {{ $row->name }}</td>
          <td class="py-1 text-right">
            {{ number_format($row->balance, 2, ',', '.') }}
          </td>
        </tr>
        @endif
      @endforeach

      {{-- Total Aset --}}
      <tr class="font-semibold border-t">
        <td class="py-2">Total Aset</td>
        <td class="py-2 text-right">
          {{ number_format($totalAssets, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- ================================ --}}
  {{--          LIABILITAS             --}}
  {{-- ================================ --}}
  <div class="bg-white rounded-xl shadow p-4 mb-4">
    <h2 class="font-semibold text-lg mb-2">Liabilitas</h2>

    <table class="w-full text-sm">
      @foreach ($liabilities as $row)
        @if ($row->balance != 0)
        <tr>
          <td class="py-1">{{ $row->code }} - {{ $row->name }}</td>
          <td class="py-1 text-right">
            {{ number_format($row->balance, 2, ',', '.') }}
          </td>
        </tr>
        @endif
      @endforeach

      {{-- Total Liabilitas --}}
      <tr class="font-semibold border-t">
        <td class="py-2">Total Liabilitas</td>
        <td class="py-2 text-right">
          {{ number_format($totalLiabilities, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- ================================ --}}
  {{--            EKUITAS              --}}
  {{-- ================================ --}}
  <div class="bg-white rounded-xl shadow p-4 mb-4">
    <h2 class="font-semibold text-lg mb-2">Ekuitas</h2>

    <table class="w-full text-sm">
      @foreach ($equities as $row)
        @if ($row->balance != 0)
        <tr>
          <td class="py-1">{{ $row->code }} - {{ $row->name }}</td>
          <td class="py-1 text-right">
            {{ number_format($row->balance, 2, ',', '.') }}
          </td>
        </tr>
        @endif
      @endforeach

      {{-- Total Ekuitas --}}
      <tr class="font-semibold border-t">
        <td class="py-2">Total Ekuitas</td>
        <td class="py-2 text-right">
          {{ number_format($totalEquities, 2, ',', '.') }}
        </td>
      </tr>

      {{-- Total Liabilitas + Ekuitas --}}
      <tr class="font-semibold border-t">
        <td class="py-2">Total Liabilitas + Ekuitas</td>
        <td class="py-2 text-right">
          {{ number_format($totalLiabEquity, 2, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

</div>
@endsection
