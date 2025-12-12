{{-- resources/views/driver_salary/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Driver Payroll')

@section('content')
<div class="p-6">

  {{-- Filter periode --}}
  <div class="flex items-center gap-3 mb-4">
    <form method="GET" action="{{ route('driver-salary.index') }}" class="flex items-center gap-2">
      <label class="text-sm text-gray-700">Periode</label>
      <input type="month"
             name="period"
             value="{{ $period->format('Y-m') }}"
             class="border rounded px-3 py-2">
      <button type="submit" class="px-3 py-2 bg-gray-200 rounded hover:bg-gray-300 text-sm">
        Go
      </button>
    </form>
  </div>

  {{-- Flash message --}}
  @if(session('success'))
    <div class="mb-3 rounded-lg bg-green-50 text-green-700 px-4 py-2">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="mb-3 rounded-lg bg-red-50 text-red-700 px-4 py-2">
      {{ session('error') }}
    </div>
  @endif

    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">
            Driver Payroll - {{ $period->format('F Y') }}
        </h1>

        <div class="flex gap-2">
        {{-- Tombol Recalculate --}}
            <form action="{{ route('driver-salary.recalculate') }}" method="POST"
                onsubmit="return confirm('Hitung ulang payroll dari orders untuk periode ini? Data payroll lama akan diganti.');">
            @csrf
            <input type="hidden" name="period" value="{{ $period->format('Y-m') }}">
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-orange-500 text-white text-sm font-medium hover:bg-orange-600">
                Recalculate dari Orders
            </button>
            </form>
        </div>
    </div>


  {{-- Tabel payroll --}}
  <div class="bg-white rounded-xl shadow-sm p-6">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="border-b border-gray-200 text-gray-700">
          <th class="py-3 px-4 font-semibold">Driver</th>
          <th class="py-3 px-4 font-semibold text-right">Base Salary</th>
          <th class="py-3 px-4 font-semibold text-right">Total KM</th>
          <th class="py-3 px-4 font-semibold text-right">Rate / KM</th>
          <th class="py-3 px-4 font-semibold text-right">Bonus</th>
          <th class="py-3 px-4 font-semibold text-right">Total Salary</th>
          <th class="py-3 px-4 font-semibold text-center">Status</th>
          <th class="py-3 px-4 font-semibold text-center">Actions</th>
        </tr>
      </thead>
      <tbody class="bg-white">
        @forelse($salaries as $row)
          <tr class="border-b border-gray-100 hover:bg-gray-50">
            <td class="py-3 px-4">
              {{ $row->driver->name ?? '-' }}
            </td>
            <td class="py-3 px-4 text-right">
              Rp {{ number_format($row->base_salary, 0, ',', '.') }}
            </td>
            <td class="py-3 px-4 text-right">
              {{ number_format($row->total_km, 2) }}
            </td>
            <td class="py-3 px-4 text-right">
              Rp {{ number_format($row->rate_per_km, 0, ',', '.') }}
            </td>
            <td class="py-3 px-4 text-right">
              Rp {{ number_format($row->bonus, 0, ',', '.') }}
            </td>
            <td class="py-3 px-4 text-right font-semibold">
              Rp {{ number_format($row->total_salary, 0, ',', '.') }}
            </td>
            <td class="py-3 px-4 text-center">
              @if($row->status === 'paid')
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                  Paid
                </span>
              @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-semibold">
                  Unpaid
                </span>
              @endif
            </td>
            <td class="py-3 px-4 text-center">
              @if($row->status === 'unpaid')
                <form action="{{ route('driver-salary.pay', $row) }}" method="POST" class="inline-block">
                  @csrf
                  <button type="submit"
                          class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-medium hover:bg-blue-700">
                    Mark as Paid
                  </button>
                </form>
              @else
                <span class="text-xs text-gray-400">Paid on {{ optional($row->payment_date)->format('Y-m-d') }}</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center py-6 text-gray-500">
              Tidak ada data payroll untuk periode ini.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="mt-4">
      {{ $salaries->links() }}
    </div>
  </div>
</div>
@endsection
