@extends('layouts.app')

@section('title', 'Truck Depreciation')

@section('content')
<div class="p-4 max-w-6xl mx-auto">

    @php
        $periodDate  = \Carbon\Carbon::createFromDate($year, $month, 1);
        $periodLabel = $periodDate->format('F Y');
        $currentPeriod = $period ?? $periodDate->format('Y-m');
    @endphp

    {{-- BARIS ATAS: PERIODE (kiri) + TOMBOL HITUNG (kanan) --}}
    <div class="flex items-center justify-between mb-4">
        {{-- Filter Periode --}}
        <form method="GET" action="{{ route('depreciation.index') }}" class="flex items-center gap-3">
            <label class="text-sm font-semibold text-gray-700">
                Periode
            </label>

            <input
                type="month"
                name="period"
                value="{{ $currentPeriod }}"
                class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B3B91]"
            >

            <button type="submit"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg text-sm font-semibold hover:bg-gray-300">
                Go
            </button>
        </form>

        {{-- Tombol Hitung Penyusutan Periode Ini (POST) --}}
        <form action="{{ route('depreciation.run') }}" method="POST">
            @csrf
            <input type="hidden" name="period" value="{{ $currentPeriod }}">
            <button type="submit"
                class="px-5 py-2 rounded-full bg-orange-500 text-white text-sm font-semibold shadow hover:bg-orange-600">
                Hitung Penyusutan Periode Ini
            </button>
        </form>
    </div>

    {{-- TITLE --}}
    <h1 class="text-2xl font-bold text-[#0B3B91] mb-3">
        Truck Depreciation - {{ $periodLabel }}
    </h1>

    {{-- CARD TABEL --}}
    <div class="bg-white rounded-2xl shadow-sm p-4 mt-2">
        <div class="flex items-center justify-between mb-3">
            <div class="text-sm font-semibold text-gray-700">
                Total Penyusutan Periode Ini:
                <span class="text-[#0B3B91]">
                    {{ number_format($total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @if ($depreciations->count() > 0)
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead class="border-b">
                    <tr class="text-gray-500">
                        <th class="py-2 px-3">Truck</th>
                        <th class="py-2 px-3">Plate</th>
                        <th class="py-2 px-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($depreciations as $dep)
                        <tr class="border-b last:border-b-0">
                            <td class="py-2 px-3">
                                {{ $dep->truck->name ?? '-' }}
                            </td>
                            <td class="py-2 px-3">
                                {{ $dep->truck->plate_number ?? '-' }}
                            </td>
                            <td class="py-2 px-3 text-right">
                                {{ number_format($dep->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="py-6 text-center text-sm text-gray-500">
                Tidak ada data penyusutan untuk periode ini.
            </div>
        @endif
    </div>
</div>
@endsection
