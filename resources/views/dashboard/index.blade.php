@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="space-y-6">

  {{-- HEADER + FILTER PERIODE --}}
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
      <p class="text-sm text-gray-500">Ringkasan operasional & keuangan perusahaan trucking Anda.</p>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-3">
      <div class="text-right">
        <p class="text-xs text-gray-500">Periode</p>
        <input type="month"
          name="month"
          value="{{ $currentMonth ?? now()->format('Y-m') }}"
          class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <button type="submit"
        class="inline-flex items-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3 py-2 rounded-lg shadow-sm">
        Tampilkan
      </button>
    </form>
  </div>

  {{-- KPI UTAMA --}}
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <x-stat-card title="Orders On Process" :value="$onProcess" sub="Active shipments" />

    <x-stat-card title="Orders Done" :value="$ordersDone" sub="Selesai periode ini" />

    <x-stat-card title="Pendapatan"
      :value="'Rp ' . number_format($revenue, 0, ',', '.')"
      sub="Akrual (posted + paid)" />

    <x-stat-card title="Laba Bersih"
      :value="'Rp ' . number_format($profit, 0, ',', '.')"
      sub="Pendapatan - Total Biaya" />
  </div>

  {{-- CHART ROW 1 (2 chart) --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-4">

    <x-card title="Pendapatan vs Biaya (6 bulan)">
      <div class="h-80">
        <canvas id="revexp"></canvas>
      </div>
    </x-card>

    <x-card title="Laba Bersih (6 bulan)">
      <div class="h-80">
        <canvas id="profitTrend"></canvas>
      </div>
    </x-card>

  </div>

  {{-- CHART ROW 2 (2 chart) --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

    <x-card title="Top Driver berdasarkan KM (bulan ini)">
      <div class="h-80">
        <canvas id="driverKm"></canvas>
      </div>
    </x-card>

    <x-card title="Pendapatan per Layanan (bulan ini)">
      <div class="h-80">
        <canvas id="serviceRevenue"></canvas>
      </div>
    </x-card>

  </div>

  {{-- CHART ROW 3 (1 chart) --}}
  <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 mt-6">

    <x-card title="Profit Margin % (6 bulan)">
      <div class="h-80">
        <canvas id="profitMargin"></canvas>
      </div>
    </x-card>

  </div>

  {{-- RINGKASAN LABA RUGI - PALING BAWAH --}}
  <x-card title="Ringkasan Laba Rugi (Periode ini)">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

      <div>
        <div class="flex justify-between py-1">
          <span>Pendapatan</span>
          <span class="font-semibold">Rp {{ number_format($revenue, 0, ',', '.') }}</span>
        </div>

        <hr class="my-1">

        <div class="flex justify-between py-1">
          <span>Biaya Operasional</span>
          <span>Rp {{ number_format($expenseFromTable, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between py-1">
          <span>Gaji Driver</span>
          <span>Rp {{ number_format($driverSalaryExpense, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between py-1">
          <span>Penyusutan Truk</span>
          <span>Rp {{ number_format($depreciationExpense, 0, ',', '.') }}</span>
        </div>

        <hr class="my-1">
        <div class="flex justify-between py-1 font-semibold">
          <span>Total Biaya</span>
          <span>Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between py-1 font-bold text-indigo-700 mt-2">
          <span>Laba Bersih</span>
          <span>Rp {{ number_format($profit, 0, ',', '.') }}</span>
        </div>
      </div>

      <div class="text-xs text-gray-500">
        <p>Catatan:</p>
        <ul class="list-disc pl-4 space-y-1">
          <li>Pendapatan dari invoice posted & paid.</li>
          <li>Biaya = operasional + penyusutan + gaji driver.</li>
          <li>Menggunakan basis akrual.</li>
        </ul>
      </div>

    </div>
  </x-card>

</div>

{{-- ===================== CHART.JS SCRIPT ===================== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const chartData      = @json($chartData);
  const serviceData    = @json($revenueByService);
  const driverKmData   = @json($topDriversKm);

  const profitArray = chartData.revenue.map((r, i) => r - chartData.expense[i]);
  const profitMarginArray = chartData.revenue.map((r, i) =>
    r == 0 ? 0 : (((r - chartData.expense[i]) / r) * 100).toFixed(1)
  );

  // CHART 1: Revenue vs Expense
  new Chart(document.getElementById('revexp'), {
    type: 'line',
    data: {
      labels: chartData.labels,
      datasets: [
        { label: 'Pendapatan', data: chartData.revenue, borderWidth: 3, borderColor:'rgba(79,70,229,1)', fill:true },
        { label: 'Biaya', data: chartData.expense, borderWidth: 3, borderColor:'rgba(239,68,68,1)', fill:true }
      ]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });

  // CHART 2: Profit Trend
  new Chart(document.getElementById('profitTrend'), {
    type: 'line',
    data: {
      labels: chartData.labels,
      datasets: [{
        label: 'Laba Bersih',
        data: profitArray,
        borderColor: 'rgba(16,185,129,1)',
        borderWidth: 3,
        fill: true
      }]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });
  
  // CHART 3: Top Driver berdasarkan KM (Horizontal Bar Chart)
  new Chart(document.getElementById('driverKm'), {
    type: 'bar',
    data: {
      labels: driverKmData.labels,
      datasets: [{
        label: 'Total KM',
        data: driverKmData.data,
        borderWidth: 1
      }]
    },
    options: {
      indexAxis: 'y', // <--- ini yang bikin horizontal
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' },
        tooltip: {
          callbacks: {
            label: function (context) {
              const value = context.parsed.x || 0;
              return value.toLocaleString('id-ID') + ' km';
            }
          }
        }
      },
      scales: {
        x: {
          ticks: {
            callback: value => value.toLocaleString('id-ID') + ' km'
          }
        },
        y: { grid: { display: false } }
      }
    }
  });

  // CHART 4: Revenue per Service
  new Chart(document.getElementById('serviceRevenue'), {
    type: 'doughnut',
    data: {
        labels: serviceData.labels,
        datasets: [{
            data: serviceData.data,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.parsed || 0;
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
  });

  // CHART 5: Profit Margin %
  // CHART 5: Profit Margin % (6 bulan)
  new Chart(document.getElementById('profitMargin'), {
    type: 'bar',
    data: {
      labels: chartData.labels,
      datasets: [{
        label: 'Profit Margin %',        // <--- TAMBAH INI
        data: profitMarginArray,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' },
        tooltip: {
          callbacks: {
            label: function (context) {
              const value = context.parsed.y || 0;
              return value + ' %';
            }
          }
        }
      },
      scales: {
        x: { grid: { display: false } },
        y: {
          ticks: {
            callback: value => value + ' %'
          },
        }
      }
    }
  });
</script>

@endsection
