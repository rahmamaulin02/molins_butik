<!DOCTYPE html>
<html>
<head>
    <title>Lokasi — Molins Butik</title>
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
        .nav-menu a:hover, .nav-menu a.active { color: #ec4899; border-bottom: 1px solid #ec4899; padding-bottom: 2px; }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, #fce4ec, #f9a8d4);
            padding: 50px 40px;
            text-align: center;
        }
        .page-header-tag { font-size: 12px; color: #be185d; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .page-header-title { font-family: 'Playfair Display', serif; font-size: 32px; color: #831843; margin-bottom: 8px; }
        .page-header-desc { font-size: 13px; color: #9d174d; }

        /* CONTENT */
        .container { max-width: 1000px; margin: 0 auto; padding: 50px 40px; }

        .lokasi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }

        /* INFO CARD */
        .info-card { background: white; border-radius: 16px; padding: 32px; border: 1px solid #fce4ec; box-shadow: 0 4px 16px rgba(236,72,153,0.08); }
        .info-title { font-family: 'Playfair Display', serif; font-size: 22px; color: #831843; margin-bottom: 24px; }

        .info-item { display: flex; gap: 14px; margin-bottom: 20px; align-items: flex-start; }
        .info-icon { width: 40px; height: 40px; background: #fce4ec; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #ec4899; font-size: 16px; flex-shrink: 0; }
        .info-label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
        .info-value { font-size: 14px; color: #1a1a1a; font-weight: 500; line-height: 1.5; }

        /* TOMBOL MAPS */
        .btn-maps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px;
            background: #ec4899;
            color: white;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            margin-top: 24px;
            transition: 0.3s;
            letter-spacing: 0.5px;
        }
        .btn-maps:hover { background: #831843; }

        /* MAP EMBED */
        .map-wrap { border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(236,72,153,0.1); border: 1px solid #fce4ec; }
        .map-wrap iframe { display: block; width: 100%; height: 420px; border: none; }

        /* JAM OPERASIONAL */
        .jam-wrap { margin-top: 32px; background: white; border-radius: 16px; padding: 28px; border: 1px solid #fce4ec; box-shadow: 0 4px 16px rgba(236,72,153,0.08); }
        .jam-title { font-family: 'Playfair Display', serif; font-size: 18px; color: #831843; margin-bottom: 16px; }
        .jam-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #fce4ec; font-size: 13px; }
        .jam-row:last-child { border-bottom: none; }
        .jam-row span:first-child { color: #666; }
        .jam-row span:last-child { font-weight: 500; color: #1a1a1a; }
        .jam-row.today span { color: #ec4899; font-weight: 600; }

        /* FOOTER */
        .footer { background: #1a1a1a; color: white; padding: 40px; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 30px; margin-top: 60px; }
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
    <a href="/toko" class="brand">Molins Butik</a>
    <div class="nav-right">
        <a href="/profil" class="nav-icon-btn"><i class="fa fa-user"></i></a>
        <a href="/keranjang" class="nav-icon-btn">
            <i class="fa fa-shopping-bag"></i>
            @php $cartCount = \App\Models\Keranjang::where('user_id', Auth::id())->sum('qty'); @endphp
            @if($cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif
        </a>
    </div>
</nav>

<div class="nav-menu">
    <a href="/toko">Beranda</a>
    <a href="/toko/produk">Produk</a>
    <a href="/pesanan">Pesanan Saya</a>
    <a href="/toko/lokasi" class="active">Lokasi</a>
    <a href="/logout">Keluar</a>
</div>

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="page-header-tag">✦ Kunjungi Kami</div>
    <div class="page-header-title">Lokasi Toko</div>
    <div class="page-header-desc">Temukan kami di Bukit Lama, Palembang</div>
</div>

<div class="container">
    <div class="lokasi-grid">

        {{-- INFO --}}
        <div>
            <div class="info-card">
                <div class="info-title">Molins Butik</div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa fa-map-marker-alt"></i></div>
                    <div>
                        <div class="info-label">Alamat</div>
                        <div class="info-value">Bukit Lama, Kota Palembang,<br>Sumatera Selatan</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <div class="info-label">Telepon / WhatsApp</div>
                        <div class="info-value">+62 85609729288</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fab fa-instagram"></i></div>
                    <div>
                        <div class="info-label">Instagram</div>
                        <div class="info-value">@molinssbutik</div>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa fa-envelope"></i></div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">molinssbutik@gmail.com</div>
                    </div>
                </div>

                <a href="https://maps.google.com/?q=2P7H+HWWW+Bukit+Lama,+Kota+Palembang,+Sumatera+Selatan" target="_blank" class="btn-maps">
                    <i class="fa fa-map-marker-alt"></i> Buka di Google Maps
                </a>
            </div>

            {{-- JAM OPERASIONAL --}}
            <div class="jam-wrap">
                <div class="jam-title">🕐 Jam Operasional</div>
                <div class="jam-row"><span>Senin – Jumat</span><span>09.00 – 21.00 WIB</span></div>
                <div class="jam-row"><span>Sabtu</span><span>09.00 – 22.00 WIB</span></div>
                <div class="jam-row"><span>Minggu</span><span>10.00 – 20.00 WIB</span></div>
            </div>
        </div>

        {{-- MAP --}}
        <div>
            <div class="map-wrap">
                <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.9929199320917!2d104.72!3d-2.9765!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMlA3SCVIVw!5e0!3m2!1sid!2sid!4v1234567890!5m2!1sid!2sid"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
            </div>
            <p style="font-size:12px; color:#999; margin-top:10px; text-align:center;">
                <i class="fa fa-info-circle"></i> Klik tombol "Buka di Google Maps" untuk navigasi langsung
            </p>
        </div>

    </div>
</div>

{{-- FOOTER --}}
<div class="footer">
    <div>
        <div class="footer-brand">Molins Butik</div>
        <div class="footer-desc">Menghadirkan koleksi fashion terkini yang elegan dan feminin untuk wanita modern yang percaya diri.</div>
    </div>
    <div>
        <div class="footer-title">Quick Links</div>
        <a href="/toko">Beranda</a>
        <a href="/toko/produk">Produk</a>
        <a href="/pesanan">Pesanan</a>
        <a href="/toko/lokasi">Lokasi</a>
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

</body>
</html>