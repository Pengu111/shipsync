<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Posisi Keuangan - {{ $periodInput }}</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    h1 { font-size: 16px; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    td { padding: 4px 2px; vertical-align: top; }
    .right { text-align: right; }
    .bold { font-weight: bold; }
    .border-top { border-top: 1px solid #000; }
  </style>
</head>
<body>
  <h1>Laporan Posisi Keuangan</h1>
  <div>Per {{ $cutoff->format('d M Y') }}</div>
  <hr>

  <h3>Aset</h3>
  <table>
    @foreach ($assets as $row)
      @if ($row->balance != 0)
      <tr>
        <td>{{ $row->code }} - {{ $row->name }}</td>
        <td class="right">{{ number_format($row->balance, 2, ',', '.') }}</td>
      </tr>
      @endif
    @endforeach
    <tr class="border-top bold">
      <td>Total Aset</td>
      <td class="right">{{ number_format($totalAssets, 2, ',', '.') }}</td>
    </tr>
  </table>

  <h3 style="margin-top: 15px;">Liabilitas</h3>
  <table>
    @foreach ($liabilities as $row)
      @if ($row->balance != 0)
      <tr>
        <td>{{ $row->code }} - {{ $row->name }}</td>
        <td class="right">{{ number_format($row->balance, 2, ',', '.') }}</td>
      </tr>
      @endif
    @endforeach
    <tr class="border-top bold">
      <td>Total Liabilitas</td>
      <td class="right">{{ number_format($totalLiabilities, 2, ',', '.') }}</td>
    </tr>
  </table>

  <h3 style="margin-top: 15px;">Ekuitas</h3>
  <table>
    @foreach ($equities as $row)
      @if ($row->balance != 0)
      <tr>
        <td>{{ $row->code }} - {{ $row->name }}</td>
        <td class="right">{{ number_format($row->balance, 2, ',', '.') }}</td>
      </tr>
      @endif
    @endforeach
    <tr class="border-top bold">
      <td>Total Ekuitas</td>
      <td class="right">{{ number_format($totalEquities, 2, ',', '.') }}</td>
    </tr>
    <tr class="border-top bold">
      <td>Total Liabilitas + Ekuitas</td>
      <td class="right">{{ number_format($totalLiabEquity, 2, ',', '.') }}</td>
    </tr>
  </table>
</body>
</html>
