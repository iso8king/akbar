<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - Data Tidak Ditemukan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; color: #333; }
        .card { max-width: 480px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #e74c3c; }
        h1 { font-size: 60px; margin: 0; color: #e74c3c; }
        .detail { background: #fdf2e9; color: #d35400; padding: 10px; border-radius: 6px; margin: 15px 0; font-weight: bold; }
        .btn { display: inline-block; margin-top: 12px; padding: 9px 18px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h1>404</h1>
    <h3>Halaman atau Data Tidak Ditemukan</h3>
    @if ($exception->getMessage())
        <div class="detail">{{ $exception->getMessage() }}</div>
    @endif
    <a href="{{ url('/kas/laporan') }}" class="btn">Kembali ke Laporan Kas</a>
</div>
</body>
</html>
