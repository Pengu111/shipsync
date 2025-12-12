@extends('layouts.app')

@section('title', 'Laporan Arus Kas')

@section('content')
<div class="p-6 max-w-4xl mx-auto">
  <x-page-header title="Laporan Arus Kas" />

  {{-- FILTER --}}
  <form method="GET" action="{{ route('reports.cash_flow') }}"
        class="flex items-center gap-3 mb-4">
    <label class="text-sm">Periode</label>
    <input type="month" name="period" value="{{ $periodInput }}"
           class="border rounded px-2 py-1 text-sm">
    <button class="bg-[#0B3B91] text-white px-3 py-1 rounded text-sm">
      Tampilkan
    </button>
    <button type="button" onclick="window.print()"
            class="bg-green-600 text-white px-3 py-1 rounded text-sm">
      Print
    </button>
    <a href="{{ route('reports.cash_flow.pdf', ['period' => $periodInput]) }}"
       class="bg-red-600 text-white px-3 py-1 rounded text-sm">
      Download PDF
    </a>
  </form>

  {{-- LAPORAN --}}
  <div class="bg-white rounded-xl shadow p-4 text-sm">

    {{-- KAS MASUK --}}
    <table class="w-full">
      <tr class="font-semibold">
        <td class="py-2">Kas Masuk</td>
        <td class="py-2 text-right">
          {{ number_format($kasMasuk, 2, ',', '.') }}
        </td>
      </tr>

      {{-- DETAIL KAS MASUK --}}
      @foreach($groupMasuk as $row)
        <tr>
          <td class="pl-6 py-1 text-gray-700">
            - {{ $row->reference_type }}
          </td>
          <td class="py-1 text-right">
            {{ number_format($row->total, 2, ',', '.') }}
          </td>
        </tr>
      @endforeach

          {{-- KAS KELUAR --}}
    <tr class="font-semibold border-top">
      <td class="py-2">Kas Keluar</td>
      <td class="py-2 text-right">
        {{ number_format($kasKeluar, 2, ',', '.') }}
      </td>
    </tr>

    @foreach($groupKeluar as $row)
      {{-- BARIS UTAMA --}}
      <tr>
        <td class="pl-6 py-1 text-gray-700">
          - {{ $row->reference_type }}
        </td>
        <td class="py-1 text-right">
          {{ number_format($row->total, 2, ',', '.') }}
        </td>
      </tr>

      {{-- JIKA EXPENSE → DETAIL CATEGORY --}}
      @if($row->reference_type === 'expense')
        @foreach($expenseByCategory as $exp)
          <tr>
            <td class="pl-12 py-1 text-gray-500">
              • {{ str_replace('_', ' ', $exp->category) }}
            </td>
            <td class="py-1 text-right text-gray-600">
              {{ number_format($exp->total, 2, ',', '.') }}
            </td>
          </tr>
        @endforeach
      @endif
    @endforeach

      {{-- ARUS KAS BERSIH --}}
      <tr class="border-t font-bold">
        <td class="py-2">Arus Kas Bersih</td>
        <td class="py-2 text-right">
          {{ number_format($netCash, 2, ',', '.') }}
        </td>
      </tr>
    </table>

  </div>
</div>
@endsection
