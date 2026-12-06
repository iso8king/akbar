<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Sistem Kas Kelompok</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; width: 380px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #1e8449; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .err { color: #c0392b; font-size: 13px; margin-top: 8px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Registrasi Akun Kas</h2>
    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ url('/kas/register') }}">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password (min. 6 karakter)</label>
        <input type="password" name="password" required>
        <label>Role</label>
        <select name="role" required>
            <option value="anggota">Anggota</option>
            <option value="bendahara">Bendahara</option>
        </select>
        <button type="submit">Daftar</button>
    </form>
    <p style="text-align:center;font-size:14px;"><a href="{{ url('/kas/login') }}">Sudah punya akun? Login</a></p>
</div>
</body>
</html>
