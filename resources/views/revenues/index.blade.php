@extends('layouts.app')

@section('title', 'Revenues')

@section('content')
<div class="max-w-6xl mx-auto py-6">

  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-semibold">Revenue Dashboard</h2>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-4">
      <h3 class="font-semibold mb-3">Pendapatan per Bulan</h3>

      {{-- Chart container: fixed height to avoid giant/stretch problem --}}
      <div style="height:360px;" class="w-full">
        <canvas id="revenueChart" class="w-full h-full"></canvas>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
      <h3 class="font-semibold mb-3">Ringkasan Bulanan (terbaru)</h3>
      <div class="space-y-3 text-sm">
        @forelse($monthly as $m)
          <div class="flex justify-between">
            <div class="text-gray-700">{{ \Carbon\Carbon::createFromFormat('Y-m', $m->month)->format('F Y') }}</div>
            <div class="font-semibold">Rp {{ number_format($m->total,0,',','.') }}</div>
          </div>
        @empty
          <div class="text-gray-500">Belum ada data bulanan.</div>
        @endforelse
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow p-4 mb-6">
    <h3 class="font-semibold mb-3">Recent Payments</h3>
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-gray-600 bg-gray-50">
          <tr>
            <th class="px-4 py-2">Paid At</th>
            <th class="px-4 py-2">Invoice No</th>
            <th class="px-4 py-2">Customer</th>
            <th class="px-4 py-2 text-right">Amount</th>
            <th class="px-4 py-2">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recent as $r)
            <tr class="border-b">
              <td class="px-4 py-2">{{ $r->paid_at ? $r->paid_at->format('d/m/Y H:i') : '-' }}</td>
              <td class="px-4 py-2">{{ optional($r->invoice)->invoice_number ?? '-' }}</td>
              <td class="px-4 py-2">{{ optional(optional($r->invoice)->customer)->name ?? '-' }}</td>
              <td class="px-4 py-2 text-right font-semibold">Rp {{ number_format($r->amount,0,',','.') }}</td>
              <td class="px-4 py-2">
                @if(optional($r->invoice)->payment_proof)
                  <a href="{{ asset('storage/' . $r->invoice->payment_proof) }}" target="_blank"
                     class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 text-sm">View Proof</a>
                @else
                  <span class="text-xs text-gray-400">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No payments yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>


{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  (function(){
    // data passed from controller
    const months = {!! json_encode(($chartMonths ?? collect())->toArray()) !!}; // chronological
    const values = {!! json_encode(($chartValues ?? collect())->toArray()) !!};

    // human-friendly labels, e.g. "Nov 2025"
    const labels = months.map(m => {
      if (!m) return '';
      const parts = String(m).split('-');
      if (parts.length < 2) return m;
      const year = parts[0], month = parts[1];
      const d = new Date(year, parseInt(month,10)-1, 1);
      return d.toLocaleString('default', { month: 'short', year: 'numeric' });
    });

    const ctx = document.getElementById('revenueChart').getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Pendapatan',
          data: values,
          backgroundColor: 'rgba(11,59,145,0.85)',
          borderRadius: 6,
          barPercentage: 0.6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false, // important: prevents giant stretching
        layout: { padding: { top: 8, bottom: 8 } },
        scales: {
          x: {
            grid: { display: false }
          },
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                // format as IDR with thousands separator
                if (Number.isFinite(value)) {
                  return 'Rp ' + Number(value).toLocaleString();
                }
                return value;
              }
            },
            grid: {
              color: '#f3f4f6'
            }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                const v = context.parsed.y;
                return 'Rp ' + Number(v).toLocaleString();
              }
            }
          }
        }
      }
    });
  })();
</script>
@endsection
