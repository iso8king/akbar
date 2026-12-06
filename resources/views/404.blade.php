<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding: 60px; color: #333; }
        .box { max-width: 480px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { font-size: 48px; margin: 0 0 10px; color: #c0392b; }
        a { display: inline-block; margin-top: 15px; padding: 10px 18px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>404</h1>
        <p>Data transaksi tidak ditemukan.</p>
        <a href="{{ url('/kas/laporan') }}">Kembali ke Laporan</a>
    </div>
</body>
</html>