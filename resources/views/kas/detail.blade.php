<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi {{ $transaksi->kode }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .btn { display: inline-block; margin-top: 15px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Detail Transaksi</h2>
    <p><b>Kode:</b> {{ $transaksi->kode }}</p>
    <p><b>Tanggal:</b> {{ $transaksi->tanggal }}</p>
    <p><b>Keterangan:</b> {{ $transaksi->keterangan }}</p>
    <p><b>Kategori:</b> {{ $transaksi->kategori }}</p>
    <p><b>Nominal:</b> Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}</p>
    <a href="{{ url('/kas/laporan') }}" class="btn">Kembali</a>
</div>
</body>
</html>
