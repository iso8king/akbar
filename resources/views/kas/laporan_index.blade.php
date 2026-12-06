<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kas & Laporan Kelompok</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 980px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .form-box { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; margin-bottom: 20px; }
        .grid-form { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
        input, select { padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-save { background: #1e8449; }
        .btn-filter { background: #34495e; }
        .btn-pdf { background: #e74c3c; }
        .btn-preview { background: #e67e22; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        .btn-logout { background: #c0392b; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .text-right { text-align: right; }
        .ok { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
        .err { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
        .summary { margin-top: 18px; padding: 15px; background: #eef6ff; border-left: 5px solid #2980b9; border-radius: 5px; line-height: 1.8; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div>
            <h2 style="margin:0;">Kas & Laporan Kelompok ({{ $kategori_aktif }})</h2>
            <small>Login sebagai: <b>{{ Auth::user()->name }}</b> ({{ Auth::user()->role }})</small>
        </div>
        <form method="POST" action="{{ url('/kas/logout') }}" class="no-print">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    @if (session('sukses'))
        <div class="ok no-print">{{ session('sukses') }}</div>
    @endif

    @if (session('error_proses'))
        <div class="err no-print"><b>Error Try-Catch:</b> {{ session('error_proses') }}</div>
    @endif

    @if ($errors->any())
        <div class="err no-print">{{ $errors->first() }}</div>
    @endif

    @if (Auth::user()->role === 'bendahara')
        <div class="form-box no-print">
            <b>Input Transaksi Baru (Khusus Bendahara)</b>
            <form method="POST" action="{{ url('/kas/transaksi') }}" class="grid-form" style="margin-top:10px;">
                @csrf
                <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Kode (cth: KAS-01)" required>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Keterangan" required>
                <select name="kategori">
                    <option value="Pemasukan" {{ old('kategori') == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="Pengeluaran" {{ old('kategori') == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
                <input type="number" name="nominal" value="{{ old('nominal') }}" placeholder="Nominal (Rp)" required>
                <button type="submit" class="btn btn-save">Simpan</button>
            </form>
        </div>
    @endif

    <div class="form-box no-print" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <form method="GET" action="{{ url('/kas/laporan') }}">
            <label><b>Filter:</b></label>
            <select name="kategori">
                <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua</option>
                <option value="Pemasukan" {{ $kategori_aktif == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="Pengeluaran" {{ $kategori_aktif == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan</button>
        </form>

        <div>
            <a href="{{ url('/kas/laporan/pdf?kategori=' . $kategori_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/kas/laporan/pdf?kategori=' . $kategori_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/kas/laporan/excel?kategori=' . $kategori_aktif) }}" class="btn btn-excel">Export CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Cetak</button>
        </div>
    </div>

    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Kategori</th>
            <th class="text-right">Nominal (Rp)</th>
            <th class="no-print">Detail</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($transaksi as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><b>{{ $item->kode }}</b></td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>{{ $item->kategori }}</td>
                <td class="text-right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                <td class="no-print"><a href="{{ url('/kas/transaksi/' . $item->id) }}">Lihat</a></td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;">Belum ada data transaksi.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="summary">
        <b>Total Pemasukan:</b> Rp {{ number_format($rekap['pemasukan'], 0, ',', '.') }}<br>
        <b>Total Pengeluaran:</b> Rp {{ number_format($rekap['pengeluaran'], 0, ',', '.') }}<br>
        <b>Saldo Akhir:</b> <b>Rp {{ number_format($rekap['saldo'], 0, ',', '.') }}</b>
    </div>
</div>
</body>
</html>
