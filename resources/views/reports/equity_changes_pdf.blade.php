<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Perubahan Ekuitas - {{ $periodInput }}</title>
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
  <h1>Laporan Perubahan Ekuitas</h1>
  @if (!empty($cutoff))
    <div>Per {{ \Carbon\Carbon::parse($cutoff)->format('d M Y') }}</div>
  @endif
  <hr>

  <table>
    <tr>
      <td class="py-2">Modal Awal</td>
      <td class="right">{{ number_format($modalAwal, 2, ',', '.') }}</td>
    </tr>
    <tr>
      <td class="py-2">Tambahan Modal</td>
      <td class="right">{{ number_format($modalTambah, 2, ',', '.') }}</td>
    </tr>
    <tr>
      <td class="py-2">Laba / Rugi Tahun Berjalan</td>
      <td class="right">{{ number_format($labaBerjalan, 2, ',', '.') }}</td>
    </tr>
    <tr class="border-top bold">
      <td class="py-2">Modal Akhir</td>
      <td class="right">{{ number_format($modalAkhir, 2, ',', '.') }}</td>
    </tr>
  </table>
</body>
</html>
