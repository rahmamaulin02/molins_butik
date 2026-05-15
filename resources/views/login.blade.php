<!DOCTYPE html>
<html>
<head>
    <title>Login Molins Butik</title>
    <style>
        body { background: #fce4ec; font-family: 'Poppins', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box {
            width: 350px; background: white; padding: 30px;
            border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 { color: #831843; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #ec4899; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        button:hover { background: #db2777; }
        .reg-link { margin-top: 15px; font-size: 13px; }
        .reg-link a { color: #ec4899; text-decoration: none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Login Molins Butik 🎀</h2>

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <p style="color:red; font-size: 13px;">{{ session('error') }}</p>
    @endif

    <div class="reg-link">
        Belum punya akun? <a href="/register">Daftar di sini</a>
    </div>
</div>
</body>
</html>