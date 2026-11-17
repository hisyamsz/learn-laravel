<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal E-Perpustakaan</title>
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
            max-width: 400px;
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
        input {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #3498db;
        }
        button {
            width: 100%;
            margin-top: 22px;
            padding: 11px;
            background: #3498db;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #2980b9;
        }
        .alert-sukses {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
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
    <h2>Login Portal Perpustakaan</h2>

    @if (session('sukses'))
        <div class="alert-sukses">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/perpus/login') }}">
        @csrf
        <label>Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kampus.ac.id" required>

        <label>Kata Sandi</label>
        <input type="password" name="password" placeholder="Masukkan kata sandi" required>

        <button type="submit">Masuk ke Portal</button>
    </form>

    <div class="link">
        Belum memiliki akun? <a href="{{ url('/perpus/register') }}">Daftar di sini</a>
    </div>
</div>
</body>
</html>
