<!DOCTYPE html>
<html>
<head>
    <title>Daftar - Molins Butik</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffd6e8, #fce4ec);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }
        .logo { text-align: center; margin-bottom: 24px; }
        .logo h1 { font-size: 22px; font-weight: 600; color: #831843; }
        .logo p { font-size: 13px; color: #be185d; }
        label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: #831843; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #e0c8d0; border-radius: 8px; font-size: 13px; font-family: 'Poppins', sans-serif; margin-bottom: 14px; }
        input:focus { outline: none; border-color: #ec4899; }
        .btn { width: 100%; padding: 11px; background: #ec4899; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; }
        .btn:hover { background: #db2777; }
        .login-link { text-align: center; margin-top: 16px; font-size: 13px; color: #9d174d; }
        .login-link a { color: #ec4899; text-decoration: none; font-weight: 500; }
        .error { background: #feecec; color: #c62828; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h1>Molins Butik 🎀</h1>
        <p>Buat akun baru</p>
    </div>

    @if($errors->any())
    <div class="error">
        @foreach($errors->all() as $e)
            <div>• {{ $e }}</div>
        @endforeach
    </div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama kamu">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@gmail.com">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Minimal 6 karakter">

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required placeholder="Ulangi password">

        <button type="submit" class="btn">Daftar Sekarang</button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="/login">Masuk di sini</a>
    </div>
</div>
</body>
</html>