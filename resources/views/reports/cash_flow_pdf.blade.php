<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Arus Kas - {{ $periodInput }}</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    h1 { font-size: 16px; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    td { padding: 4px 2px; vertical-align: top; }
    .right { text-align: right; }
    .bold { font-weight: bold; }
    .border-top { border-top: 1px solid #000; }
    .indent-1 { padding-left: 18px; }
    .indent-2 { padding-left: 36px; }
  </style>
</head>
<body>
  <h1>Laporan Arus Kas</h1>
  @if (!empty($cutoff))
    <div>Periode: {{ \Carbon\Carbon::parse($cutoff)->format('d M Y') }}</div>
  @endif
  <hr>

  <table>
    {{-- KAS MASUK --}}
    <tr class="bold">
      <td>Kas Masuk</td>
      <td class="right">{{ number_format($kasMasuk, 2, ',', '.') }}</td>
    </tr>

    @if(!empty($groupMasuk))
      @foreach($groupMasuk as $row)
        <tr>
          <td class="indent-1">- {{ $row->reference_type }}</td>
          <td class="right">{{ number_format($row->total, 2, ',', '.') }}</td>
        </tr>
      @endforeach
    @endif

    {{-- KAS KELUAR --}}
    <tr class="bold" style="padding-top:8px;">
      <td style="padding-top:10px;">Kas Keluar</td>
      <td class="right" style="padding-top:10px;">{{ number_format($kasKeluar, 2, ',', '.') }}</td>
    </tr>

    @if(!empty($groupKeluar))
      @foreach($groupKeluar as $row)
        <tr>
          <td class="indent-1">- {{ $row->reference_type }}</td>
          <td class="right">{{ number_format($row->total, 2, ',', '.') }}</td>
        </tr>

        {{-- KHUSUS EXPENSE: BREAKDOWN PER CATEGORY --}}
        @if($row->reference_type === 'expense' && !empty($expenseByCategory))
          @foreach($expenseByCategory as $exp)
            <tr>
              <td class="indent-2">• {{ str_replace('_',' ', $exp->category) }}</td>
              <td class="right">{{ number_format($exp->total, 2, ',', '.') }}</td>
            </tr>
          @endforeach
        @endif
      @endforeach
    @endif

    {{-- NET CASH --}}
    <tr class="border-top bold">
      <td style="padding-top:8px;">Arus Kas Bersih</td>
      <td class="right" style="padding-top:8px;">{{ number_format($netCash, 2, ',', '.') }}</td>
    </tr>
  </table>
</body>
</html>
