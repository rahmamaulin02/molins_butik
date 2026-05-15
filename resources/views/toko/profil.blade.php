<!DOCTYPE html>
<html>
<head>
    <title>Profil Saya - Molins Butik</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #fff9fb; color: #1a1a1a; }
        .topbar { background: #f9c6d8; text-align: center; padding: 8px; font-size: 12px; color: #831843; font-weight: 500; letter-spacing: 1px; }
        .navbar { background: white; padding: 16px 40px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #fce4ec; position: sticky; top: 0; z-index: 100; }
        .brand { font-family: 'Playfair Display', serif; font-size: 28px; color: #831843; text-decoration: none; font-style: italic; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-icon-btn { color: #9d174d; font-size: 16px; text-decoration: none; position: relative; }
        .cart-badge { position: absolute; top: -6px; right: -6px; background: #ec4899; color: white; border-radius: 50%; width: 16px; height: 16px; font-size: 9px; display: flex; align-items: center; justify-content: center; }
        .nav-menu { background: white; border-bottom: 1px solid #fce4ec; display: flex; justify-content: center; gap: 32px; padding: 12px; }
        .nav-menu a { font-size: 13px; color: #9d174d; text-decoration: none; transition: 0.2s; }
        .nav-menu a:hover, .nav-menu a.active { color: #ec4899; }

        .page-header { background: linear-gradient(135deg, #fce4ec, #f9a8d4); padding: 30px 40px; text-align: center; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; color: #831843; margin-bottom: 4px; }
        .page-sub { font-size: 13px; color: #9d174d; }

        .container { max-width: 800px; margin: 30px auto; padding: 0 40px 40px; display: grid; grid-template-columns: 280px 1fr; gap: 20px; align-items: start; }

        .sidebar-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; position: sticky; top: 80px; }
        .avatar-section { background: linear-gradient(135deg, #fce4ec, #f9a8d4); padding: 24px; text-align: center; }
        .avatar { width: 80px; height: 80px; border-radius: 50%; overflow: hidden; background: white; border: 3px solid white; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-initial { font-size: 28px; font-weight: 600; color: #ec4899; }
        .user-name { font-size: 15px; font-weight: 600; color: #831843; margin-bottom: 4px; }
        .user-email { font-size: 12px; color: #be185d; }
        .user-role { display: inline-block; background: #fce7f3; color: #9d174d; font-size: 10px; padding: 2px 10px; border-radius: 10px; margin-top: 6px; }

        .sidebar-menu { padding: 12px; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; font-size: 13px; color: #9d174d; text-decoration: none; transition: 0.2s; cursor: pointer; }
        .menu-item:hover, .menu-item.active { background: #fce7f3; color: #ec4899; font-weight: 500; }
        .menu-item i { width: 16px; text-align: center; }

        .main-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .card-header { padding: 18px 22px; border-bottom: 1px solid #fce4ec; background: #fff9fb; display: flex; align-items: center; gap: 10px; }
        .card-header-icon { width: 34px; height: 34px; border-radius: 50%; background: #fce4ec; display: flex; align-items: center; justify-content: center; color: #ec4899; }
        .card-header-title { font-size: 15px; font-weight: 500; color: #831843; }
        .card-body { padding: 22px; }

        label { display: block; font-size: 12px; font-weight: 500; color: #831843; margin-bottom: 6px; }
        input, textarea, select { width: 100%; padding: 10px 14px; border: 1px solid #f9a8d4; border-radius: 8px; font-size: 13px; font-family: 'Poppins', sans-serif; outline: none; transition: 0.2s; margin-bottom: 14px; }
        input:focus, textarea:focus { border-color: #ec4899; box-shadow: 0 0 0 3px rgba(236,72,153,0.1); }
        input:disabled { background: #f9f9f9; color: #999; }
        textarea { resize: vertical; }
        .input-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        .btn-save { padding: 11px 28px; background: #ec4899; color: white; border: none; border-radius: 25px; font-size: 13px; font-weight: 500; cursor: pointer; font-family: 'Poppins', sans-serif; transition: 0.2s; letter-spacing: 0.5px; }
        .btn-save:hover { background: #db2777; }

        .foto-upload { border: 2px dashed #f9a8d4; border-radius: 12px; padding: 20px; text-align: center; cursor: pointer; margin-bottom: 14px; transition: 0.2s; background: #fff9fb; }
        .foto-upload:hover { border-color: #ec4899; background: #fce7f3; }
        .foto-preview { width: 80px; height: 80px; border-radius: 50%; overflow: hidden; margin: 0 auto 10px; background: #fce4ec; display: flex; align-items: center; justify-content: center; font-size: 30px; }
        .foto-preview img { width: 100%; height: 100%; object-fit: cover; }
        .foto-label { font-size: 12px; color: #be185d; }

        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; border: 1px solid #c8e6c9; display: flex; align-items: center; gap: 8px; }
        .error-msg { background: #feecec; color: #c62828; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; border: 1px solid #ffcdd2; }

        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
        .stat-item { background: #fff9fb; border: 1px solid #fce4ec; border-radius: 10px; padding: 14px; text-align: center; }
        .stat-num { font-size: 22px; font-weight: 600; color: #ec4899; }
        .stat-label { font-size: 11px; color: #9d174d; margin-top: 4px; }

        .marquee-wrap { background: #831843; padding: 10px 0; overflow: hidden; white-space: nowrap; margin-top: 40px; }
        .marquee-inner { display: inline-block; animation: marquee 20s linear infinite; }
        .marquee-inner span { color: white; font-size: 12px; letter-spacing: 2px; margin: 0 20px; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        .footer { background: #1a1a1a; color: white; padding: 40px; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 30px; }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 22px; color: #f9a8d4; margin-bottom: 12px; font-style: italic; }
        .footer-desc { font-size: 12px; color: #999; line-height: 1.7; }
        .footer-title { font-size: 13px; font-weight: 600; letter-spacing: 1px; margin-bottom: 14px; color: #f9a8d4; text-transform: uppercase; }
        .footer a { display: block; font-size: 12px; color: #999; text-decoration: none; margin-bottom: 8px; }
        .footer a:hover { color: #f9a8d4; }
        .footer-bottom { background: #111; text-align: center; padding: 14px; font-size: 11px; color: #666; }
    </style>
</head>
<body>

<div class="topbar">✦ GRATIS ONGKIR UNTUK PEMBELIAN DI ATAS Rp 300.000 ✦</div>

<nav class="navbar">
    <a href="/toko" style="color:#9d174d; font-size:16px;"><i class="fa fa-search"></i></a>
    <a href="/toko" class="brand">Molins Butik</a>
    <div class="nav-right">
        <a href="/profil" class="nav-icon-btn" style="color:#ec4899;"><i class="fa fa-user"></i></a>
        <a href="/keranjang" class="nav-icon-btn">
            <i class="fa fa-shopping-bag"></i>
            @php $cartCount = \App\Models\Keranjang::where('user_id', Auth::id())->sum('qty'); @endphp
            @if($cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif
        </a>
    </div>
</nav>

<div class="nav-menu">
    <a href="/toko">Beranda</a>
    <a href="/toko">Produk</a>
    <a href="/pesanan">Pesanan Saya</a>
    <a href="/logout">Keluar</a>
</div>

<div class="page-header">
    <div class="page-title">Profil Saya</div>
    <div class="page-sub">Kelola informasi akunmu</div>
</div>

<div class="container">

    {{-- Sidebar --}}
    <div class="sidebar-card">
        <div class="avatar-section">
            <div class="avatar">
                @if($user->foto)
                    <img src="{{ asset('storage/' . $user->foto) }}">
                @else
                    <span class="avatar-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-email">{{ $user->email }}</div>
            <span class="user-role">{{ ucfirst($user->role) }}</span>
        </div>
        <div class="sidebar-menu">
            <div class="menu-item active" onclick="showTab('profil')">
                <i class="fa fa-user"></i> Informasi Profil
            </div>
            <div class="menu-item" onclick="showTab('password')">
                <i class="fa fa-lock"></i> Ubah Password
            </div>
            <a href="/pesanan" class="menu-item">
                <i class="fa fa-box"></i> Pesanan Saya
            </a>
            <a href="/keranjang" class="menu-item">
                <i class="fa fa-shopping-bag"></i> Keranjang
            </a>
            <a href="/logout" class="menu-item" style="color:#e24b4a;">
                <i class="fa fa-sign-out-alt"></i> Keluar
            </a>
        </div>
    </div>

    {{-- Main Content --}}
    <div>

        @if(session('success'))
        <div class="success-msg"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="error-msg">
            @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
        </div>
        @endif

        {{-- Statistik --}}
        @php
            $totalPesanan  = \App\Models\Pesanan::where('user_id', Auth::id())->count();
            $pesananSelesai = \App\Models\Pesanan::where('user_id', Auth::id())->where('status', 'selesai')->count();
            $totalBelanja  = \App\Models\Pesanan::where('user_id', Auth::id())->where('status', 'selesai')->sum('total_harga');
        @endphp
        <div class="stat-grid">
            <div class="stat-item">
                <div class="stat-num">{{ $totalPesanan }}</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">{{ $pesananSelesai }}</div>
                <div class="stat-label">Pesanan Selesai</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="font-size:14px;">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                <div class="stat-label">Total Belanja</div>
            </div>
        </div>

        {{-- Tab Profil --}}
        <div class="main-card">
            <div id="tab-profil" class="tab-content active">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fa fa-user"></i></div>
                    <div class="card-header-title">Informasi Profil</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="/profil/update" enctype="multipart/form-data">
                        @csrf

                        {{-- Foto --}}
                        <div class="foto-upload" onclick="document.getElementById('fotoInput').click()">
                            <div class="foto-preview">
                                @if($user->foto)
                                    <img id="fotoPreview" src="{{ asset('storage/' . $user->foto) }}">
                                @else
                                    <span id="fotoEmoji">👤</span>
                                @endif
                            </div>
                            <div class="foto-label"><i class="fa fa-camera"></i> Klik untuk ganti foto profil</div>
                        </div>
                        <input type="file" id="fotoInput" name="foto" hidden accept="image/*" onchange="previewFoto(this)">

                        <div class="input-grid">
                            <div>
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div>
                                <label>Email</label>
                                <input type="email" value="{{ $user->email }}" disabled>
                            </div>
                        </div>

                        <div class="input-grid">
                            <div>
                                <label>No. HP</label>
                                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                            </div>
                            <div>
                                <label>Role</label>
                                <input type="text" value="{{ ucfirst($user->role) }}" disabled>
                            </div>
                        </div>

                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" placeholder="Jl. Nama Jalan No. XX...">{{ old('alamat', $user->alamat) }}</textarea>

                        <button type="submit" class="btn-save">
                            <i class="fa fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tab Password --}}
            <div id="tab-password" class="tab-content">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fa fa-lock"></i></div>
                    <div class="card-header-title">Ubah Password</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="/pengaturan/password">
                        @csrf
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" required placeholder="Masukkan password lama">

                        <label>Password Baru</label>
                        <input type="password" name="password_baru" required placeholder="Minimal 6 karakter">

                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_baru_confirmation" required placeholder="Ulangi password baru">

                        <button type="submit" class="btn-save">
                            <i class="fa fa-key"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="marquee-wrap">
    <div class="marquee-inner">
        <span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span><span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span><span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span>
    </div>
</div>

<div class="footer">
    <div>
        <div class="footer-brand">Molins Butik</div>
        <div class="footer-desc">Menghadirkan koleksi fashion terkini yang elegan dan feminin untuk wanita modern yang percaya diri.</div>
    </div>
    <div>
        <div class="footer-title">Quick Links</div>
        <a href="/toko">Beranda</a>
        <a href="/toko">Produk</a>
        <a href="/pesanan">Pesanan</a>
    </div>
    <div>
        <div class="footer-title">Customer Care</div>
        <a href="#">FAQ</a>
        <a href="#">Kontak</a>
        <a href="#">Pengembalian</a>
    </div>
    <div>
        <div class="footer-title">Tentang</div>
        <div style="font-size:12px; color:#999; line-height:1.7;">Molins Butik adalah toko fashion online yang menghadirkan koleksi terbaik untuk kamu.</div>
    </div>
</div>
<div class="footer-bottom">© 2026 Molins Butik. All rights reserved. Made with ♥</div>

<script>
function showTab(name) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    event.currentTarget.classList.add('active');
}

function previewFoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.querySelector('.foto-preview');
            preview.innerHTML = '<img id="fotoPreview" src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>