<!DOCTYPE html>
<html>
<head>
    <title>Keranjang - Molins Butik</title>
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
        .nav-menu a:hover { color: #ec4899; }

        .page-header { background: linear-gradient(135deg, #fce4ec, #f9a8d4); padding: 30px 40px; text-align: center; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; color: #831843; margin-bottom: 4px; }
        .page-sub { font-size: 13px; color: #9d174d; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 40px; }
        .grid { display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start; }

        .cart-items { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; }
        .cart-header { padding: 16px 20px; border-bottom: 1px solid #fce4ec; display: flex; justify-content: space-between; align-items: center; }
        .cart-header-title { font-size: 14px; font-weight: 500; color: #831843; }
        .cart-count { font-size: 12px; color: #be185d; }

        .cart-item { padding: 16px 20px; border-bottom: 1px solid #fce4ec; display: flex; align-items: center; gap: 16px; transition: 0.2s; }
        .cart-item:last-child { border-bottom: none; }
        .cart-item:hover { background: #fff5f8; }
        .item-img { width: 80px; height: 80px; border-radius: 10px; overflow: hidden; background: #fce4ec; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 30px; }
        .item-img img { width: 100%; height: 100%; object-fit: cover; }
        .item-info { flex: 1; }
        .item-nama { font-size: 14px; font-weight: 500; color: #1a1a1a; margin-bottom: 4px; }
        .item-kat { font-size: 11px; color: #ec4899; background: #fce7f3; padding: 2px 8px; border-radius: 10px; display: inline-block; margin-bottom: 6px; }
        .item-harga { font-size: 14px; font-weight: 600; color: #ec4899; }
        .item-subtotal { font-size: 11px; color: #999; margin-top: 2px; }
        .item-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
        .qty-wrap { display: flex; align-items: center; gap: 8px; border: 1px solid #f9a8d4; border-radius: 20px; padding: 4px 10px; }
        .qty-btn { background: none; border: none; color: #ec4899; font-size: 16px; cursor: pointer; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; }
        .qty-num { font-size: 13px; font-weight: 500; min-width: 20px; text-align: center; color: #831843; }
        .hapus-btn { background: none; border: none; color: #e24b4a; font-size: 12px; cursor: pointer; text-decoration: underline; font-family: 'Poppins', sans-serif; }

        .empty-cart { padding: 60px 20px; text-align: center; }
        .empty-cart i { font-size: 50px; color: #f9a8d4; display: block; margin-bottom: 16px; }
        .empty-cart h3 { font-family: 'Playfair Display', serif; font-size: 20px; color: #831843; margin-bottom: 8px; }
        .empty-cart p { font-size: 13px; color: #be185d; margin-bottom: 20px; }
        .btn-shop { display: inline-block; padding: 10px 28px; background: #ec4899; color: white; border-radius: 25px; font-size: 13px; text-decoration: none; }

        .summary-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; position: sticky; top: 80px; }
        .summary-header { background: linear-gradient(135deg, #fce4ec, #f9a8d4); padding: 16px 20px; }
        .summary-title { font-family: 'Playfair Display', serif; font-size: 18px; color: #831843; }
        .summary-body { padding: 20px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 13px; color: #666; padding: 8px 0; border-bottom: 1px solid #fce4ec; }
        .summary-row:last-of-type { border-bottom: none; }
        .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 600; color: #831843; padding: 14px 0 0; margin-top: 8px; border-top: 2px solid #fce4ec; }
        .btn-checkout { display: block; width: 100%; padding: 14px; background: #ec4899; color: white; border: none; border-radius: 30px; font-size: 14px; font-weight: 500; cursor: pointer; text-align: center; text-decoration: none; margin-top: 16px; letter-spacing: 1px; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-checkout:hover { background: #db2777; }
        .btn-continue { display: block; width: 100%; padding: 12px; background: white; color: #831843; border: 1px solid #f9a8d4; border-radius: 30px; font-size: 13px; cursor: pointer; text-align: center; text-decoration: none; margin-top: 10px; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-continue:hover { background: #fce4ec; }

        .promo-input { display: flex; gap: 8px; margin-top: 16px; }
        .promo-input input { flex: 1; padding: 9px 14px; border: 1px solid #f9a8d4; border-radius: 20px; font-size: 12px; outline: none; font-family: 'Poppins', sans-serif; }
        .promo-input button { padding: 9px 16px; background: #831843; color: white; border: none; border-radius: 20px; font-size: 12px; cursor: pointer; font-family: 'Poppins', sans-serif; }

        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 10px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; border: 1px solid #c8e6c9; }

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
    <a href="/toko">Produk</a>
    <a href="/pesanan">Pesanan Saya</a>
    <a href="/logout">Keluar</a>
</div>

<div class="page-header">
    <div class="page-title">Keranjang Belanja</div>
    <div class="page-sub">{{ $items->count() }} item dalam keranjangmu</div>
</div>

<div class="container">

    @if(session('success'))
    <div class="success-msg"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    @if($items->count() > 0)
    <div class="grid">

        {{-- Items --}}
        <div class="cart-items">
            <div class="cart-header">
                <span class="cart-header-title">Produk</span>
                <span class="cart-count">{{ $items->sum('qty') }} item</span>
            </div>

            @foreach($items as $item)
            <div class="cart-item">
                <div class="item-img">
                    @if($item->produk->foto)
                        <img src="{{ asset('storage/' . $item->produk->foto) }}">
                    @else
                        <span>👗</span>
                    @endif
                </div>
                <div class="item-info">
                    <div class="item-nama">{{ $item->produk->nama }}</div>
                    @if($item->produk->kategori)
                        <span class="item-kat">{{ $item->produk->kategori }}</span>
                    @endif
                    <div class="item-harga">Rp {{ number_format($item->produk->harga, 0, ',', '.') }}</div>
                    <div class="item-subtotal">Subtotal: Rp {{ number_format($item->produk->harga * $item->qty, 0, ',', '.') }}</div>
                </div>
                <div class="item-actions">
                    <form method="POST" action="/keranjang/update/{{ $item->id }}">
                        @csrf
                        <div class="qty-wrap">
                            <button type="submit" name="qty" value="{{ $item->qty - 1 }}" class="qty-btn">−</button>
                            <span class="qty-num">{{ $item->qty }}</span>
                            <button type="submit" name="qty" value="{{ $item->qty + 1 }}" class="qty-btn">+</button>
                        </div>
                    </form>
                    <form method="POST" action="/keranjang/hapus/{{ $item->id }}">
                        @csrf
                        <button type="submit" class="hapus-btn" onclick="return confirm('Hapus produk ini?')">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Summary --}}
        <div class="summary-card">
            <div class="summary-header">
                <div class="summary-title">Ringkasan Pesanan</div>
            </div>
            <div class="summary-body">
                <div class="summary-row">
                    <span>Subtotal ({{ $items->sum('qty') }} item)</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Ongkos Kirim</span>
                    <span style="color:#2e7d32;">{{ $total >= 300000 ? 'Gratis' : 'Rp 15.000' }}</span>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span style="color:#ec4899;">Rp {{ number_format($total >= 300000 ? $total : $total + 15000, 0, ',', '.') }}</span>
                </div>

                <div class="promo-input">
                    <input type="text" placeholder="Kode promo...">
                    <button>Pakai</button>
                </div>

                <a href="/checkout" class="btn-checkout">
                    <i class="fa fa-lock"></i> Checkout Sekarang
                </a>
                <a href="/toko" class="btn-continue">
                    ← Lanjut Belanja
                </a>
            </div>
        </div>
    </div>

    @else
    <div class="cart-items">
        <div class="empty-cart">
            <i class="fa fa-shopping-bag"></i>
            <h3>Keranjangmu Kosong</h3>
            <p>Yuk, temukan produk favorit kamu di toko kami!</p>
            <a href="/toko" class="btn-shop">Mulai Belanja</a>
        </div>
    </div>
    @endif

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

</body>
</html>