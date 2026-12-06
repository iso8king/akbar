<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Kelompok</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 17px; }
        .kop p { margin: 2px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 7px; text-align: left; }
        th { background: #2c3e50; color: white; text-align: center; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background: #f2f2f2; }
        .ttd { width: 100%; margin-top: 35px; }
        .ttd td { border: none; text-align: center; width: 50%; }
        .spasi { height: 60px; }
    </style>
</head>
<body>
<div class="kop">
    <h2>LAPORAN REKAPITULASI KAS KELOMPOK</h2>
    <p>Sistem Informasi Kas & Pelaporan Berbasis Laravel | Tanggal Cetak: {{ $tanggal_cetak }}</p>
</div>

<p><b>Filter Kategori:</b> {{ $kategori_aktif }} | <b>Jumlah Data:</b> {{ count($transaksi) }}</p>

<table>
    <thead>
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th>Kategori</th>
        <th>Nominal (Rp)</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($transaksi as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->kode }}</td>
            <td>{{ $item->tanggal }}</td>
            <td>{{ $item->keterangan }}</td>
            <td>{{ $item->kategori }}</td>
            <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    <tr class="total-row">
        <td colspan="5" class="text-right">Total Pemasukan</td>
        <td class="text-right">Rp {{ number_format($rekap['pemasukan'], 0, ',', '.') }}</td>
    </tr>
    <tr class="total-row">
        <td colspan="5" class="text-right">Total Pengeluaran</td>
        <td class="text-right">Rp {{ number_format($rekap['pengeluaran'], 0, ',', '.') }}</td>
    </tr>
    <tr class="total-row">
        <td colspan="5" class="text-right">SALDO AKHIR</td>
        <td class="text-right">Rp {{ number_format($rekap['saldo'], 0, ',', '.') }}</td>
    </tr>
    </tbody>
</table>

<table class="ttd">
    <tr>
        <td>Mengetahui,<br><b>Ketua Kelompok</b><div class="spasi"></div><u>( ....................... )</u></td>
        <td>{{ $tanggal_cetak }}<br><b>Bendahara</b><div class="spasi"></div><u>( ....................... )</u></td>
    </tr>
</table>
</body>
</html>
