<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Kas Kelompok</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; }
        .card { background: white; width: 360px; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 9px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; margin-top: 18px; padding: 10px; background: #2471a3; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .ok { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 10px; font-size: 13px; }
        .err { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 10px; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login Sistem Kas</h2>
    @if (session('sukses'))
        <div class="ok">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ url('/kas/login') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
    <p style="text-align:center;font-size:14px;"><a href="{{ url('/kas/register') }}">Belum punya akun? Register</a></p>
</div>
</body>
</html>
