<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Laba Rugi - {{ $periodInput }}</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    h1 { font-size: 16px; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    td { padding: 4px 2px; }
    .right { text-align: right; }
    .bold { font-weight: bold; }
    .border-top { border-top: 1px solid #000; }
  </style>
</head>
<body>
  <h1>Laporan Laba Rugi</h1>
  <div>Periode: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</div>
  <hr>

  <h3>Pendapatan</h3>
  <table>
    @foreach ($revenues as $row)
      <tr>
        <td>{{ $row->code }} - {{ $row->name }}</td>
        <td class="right">{{ number_format($row->amount, 2, ',', '.') }}</td>
      </tr>
    @endforeach
    <tr class="border-top bold">
      <td>Total Pendapatan</td>
      <td class="right">{{ number_format($totalRevenue, 2, ',', '.') }}</td>
    </tr>
  </table>

  <h3 style="margin-top: 15px;">Beban</h3>
  <table>
    @foreach ($expenses as $row)
      <tr>
        <td>{{ $row->code }} - {{ $row->name }}</td>
        <td class="right">{{ number_format($row->amount, 2, ',', '.') }}</td>
      </tr>
    @endforeach
    <tr class="border-top bold">
      <td>Total Beban</td>
      <td class="right">{{ number_format($totalExpense, 2, ',', '.') }}</td>
    </tr>
  </table>

    <table style="font-size : 15px">
      <tr class="bold border-top">
        <td>{{ $netLabel }}</td>
        <td class="right">
        {{ number_format($netProfit, 2, ',', '.') }}
        </td>
      </tr>
    </table>
</body>
</html>
