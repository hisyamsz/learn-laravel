<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota &amp; Pustakawan - E-Perpustakaan</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 12px;
            font-size: 22px;
        }
        label {
            display: block;
            margin-top: 14px;
            font-weight: 600;
            font-size: 14px;
            color: #495057;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
        }
        button {
            width: 100%;
            margin-top: 22px;
            padding: 11px;
            background: #27ae60;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #219150;
        }
        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6c757d;
        }
        .link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>Registrasi E-Perpustakaan</h2>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/perpus/register') }}">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda" required>

        <label>Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kampus.ac.id" required>

        <label>Password (Minimal 6 Karakter)</label>
        <input type="password" name="password" placeholder="Buat kata sandi aman" required>

        <label>Pilih Role Pengguna</label>
        <select name="role" required>
            <option value="anggota">Anggota (Mahasiswa)</option>
            <option value="pustakawan">Pustakawan (Pengelola)</option>
        </select>

        <button type="submit">Daftar Akun Perpustakaan</button>
    </form>

    <div class="link">
        Sudah memiliki akun? <a href="{{ url('/perpus/login') }}">Masuk di sini</a>
    </div>
</div>
</body>
</html>
