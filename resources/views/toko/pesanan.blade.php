<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Saya - Molins Butik</title>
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

        .container { max-width: 800px; margin: 30px auto; padding: 0 40px; }

        .filter-tabs { display: flex; gap: 6px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-tab { padding: 7px 16px; border-radius: 20px; border: 1px solid #f9a8d4; background: white; color: #9d174d; font-size: 12px; cursor: pointer; text-decoration: none; transition: 0.2s; }
        .filter-tab:hover, .filter-tab.active { background: #ec4899; color: white; border-color: #ec4899; }

        .pesanan-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; margin-bottom: 14px; transition: 0.2s; }
        .pesanan-card:hover { box-shadow: 0 4px 16px rgba(236,72,153,0.12); }

        .pesanan-header { padding: 14px 18px; border-bottom: 1px solid #fce4ec; display: flex; justify-content: space-between; align-items: center; background: #fff9fb; }
        .pesanan-kode { font-size: 13px; font-weight: 600; color: #831843; }
        .pesanan-tgl { font-size: 11px; color: #bbb; margin-top: 2px; }

        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 500; }
        .status-menunggu { background: #fff3e0; color: #e65100; }
        .status-diproses { background: #e3f2fd; color: #1565c0; }
        .status-dikirim { background: #f3e5f5; color: #6a1b9a; }
        .status-selesai { background: #e8f5e9; color: #2e7d32; }
        .status-dibatalkan { background: #feecec; color: #c62828; }

        .pesanan-items { padding: 14px 18px; border-bottom: 1px solid #fce4ec; display: flex; gap: 8px; flex-wrap: wrap; }
        .mini-img { width: 50px; height: 50px; border-radius: 8px; background: #fce4ec; display: flex; align-items: center; justify-content: center; font-size: 20px; overflow: hidden; flex-shrink: 0; }
        .mini-img img { width: 100%; height: 100%; object-fit: cover; }

        .pesanan-footer { padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; }
        .pesanan-info { font-size: 12px; color: #9d174d; }
        .pesanan-total { font-size: 15px; font-weight: 600; color: #ec4899; }
        .detail-btn { font-size: 12px; color: #831843; text-decoration: none; border: 1px solid #f9a8d4; padding: 6px 14px; border-radius: 20px; transition: 0.2s; }
        .detail-btn:hover { background: #ec4899; color: white; border-color: #ec4899; }

        .empty { text-align: center; padding: 60px 20px; }
        .empty i { font-size: 50px; color: #f9a8d4; display: block; margin-bottom: 16px; }
        .empty h3 { font-family: 'Playfair Display', serif; font-size: 22px; color: #831843; margin-bottom: 8px; }
        .empty p { font-size: 13px; color: #be185d; margin-bottom: 20px; }
        .btn-shop { display: inline-block; padding: 10px 28px; background: #ec4899; color: white; border-radius: 25px; font-size: 13px; text-decoration: none; }

        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; border: 1px solid #c8e6c9; display: flex; align-items: center; gap: 8px; }

        .timeline { display: flex; align-items: center; justify-content: center; gap: 0; padding: 12px 18px; background: #fff9fb; border-bottom: 1px solid #fce4ec; }
        .tl-step { display: flex; flex-direction: column; align-items: center; gap: 4px; flex: 1; }
        .tl-dot { width: 20px; height: 20px; border-radius: 50%; border: 2px solid #f9a8d4; background: white; display: flex; align-items: center; justify-content: center; font-size: 8px; }
        .tl-dot.done { background: #ec4899; border-color: #ec4899; color: white; }
        .tl-dot.active { background: white; border-color: #ec4899; border-width: 3px; }
        .tl-label { font-size: 9px; color: #be185d; text-align: center; }
        .tl-line { flex: 1; height: 2px; background: #f9a8d4; margin-bottom: 14px; }
        .tl-line.done { background: #ec4899; }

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
    <a href="/pesanan" class="active">Pesanan Saya</a>
    <a href="/logout">Keluar</a>
</div>

<div class="page-header">
    <div class="page-title">Pesanan Saya</div>
    <div class="page-sub">Lacak dan kelola pesananmu</div>
</div>

<div class="container">

    @if(session('success'))
    <div class="success-msg">
        <i class="fa fa-check-circle" style="color:#2e7d32;"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="filter-tabs">
        <a href="/pesanan" class="filter-tab active">Semua</a>
        <a href="/pesanan?status=menunggu" class="filter-tab">Menunggu</a>
        <a href="/pesanan?status=diproses" class="filter-tab">Diproses</a>
        <a href="/pesanan?status=dikirim" class="filter-tab">Dikirim</a>
        <a href="/pesanan?status=selesai" class="filter-tab">Selesai</a>
    </div>

    @forelse($pesanan as $p)
    <div class="pesanan-card">

        {{-- Header --}}
        <div class="pesanan-header">
            <div>
                <div class="pesanan-kode"><i class="fa fa-receipt" style="color:#ec4899;"></i> {{ $p->kode_pesanan }}</div>
                <div class="pesanan-tgl">{{ $p->created_at->format('d M Y, H:i') }}</div>
            </div>
            <span class="status-badge status-{{ $p->status }}">
                @if($p->status == 'menunggu') <i class="fa fa-clock"></i>
                @elseif($p->status == 'diproses') <i class="fa fa-cog"></i>
                @elseif($p->status == 'dikirim') <i class="fa fa-truck"></i>
                @elseif($p->status == 'selesai') <i class="fa fa-check-circle"></i>
                @else <i class="fa fa-times-circle"></i>
                @endif
                {{ ucfirst($p->status) }}
            </span>
        </div>

        {{-- Timeline --}}
        @php
            $steps = ['menunggu', 'diproses', 'dikirim', 'selesai'];
            $currentIdx = array_search($p->status, $steps);
        @endphp
        @if($p->status != 'dibatalkan')
        <div class="timeline">
            @foreach($steps as $i => $step)
                <div class="tl-step">
                    <div class="tl-dot {{ $i <= $currentIdx ? 'done' : ($i == $currentIdx + 1 ? 'active' : '') }}">
                        @if($i <= $currentIdx)<i class="fa fa-check" style="font-size:8px;"></i>@endif
                    </div>
                    <div class="tl-label">{{ ucfirst($step) }}</div>
                </div>
                @if($i < count($steps) - 1)
                    <div class="tl-line {{ $i < $currentIdx ? 'done' : '' }}"></div>
                @endif
            @endforeach
        </div>
        @endif

        {{-- Gambar produk --}}
        <div class="pesanan-items">
            @foreach($p->details->take(4) as $d)
            <div class="mini-img">
                @if($d->produk->foto)
                    <img src="{{ asset('storage/' . $d->produk->foto) }}">
                @else
                    <span>👗</span>
                @endif
            </div>
            @endforeach
            @if($p->details->count() > 4)
                <div class="mini-img" style="background:#fce4ec; color:#ec4899; font-size:12px; font-weight:500;">
                    +{{ $p->details->count() - 4 }}
                </div>
            @endif
            <div style="font-size:12px; color:#9d174d; align-self:center; margin-left:4px;">
                {{ $p->details->sum('qty') }} item
            </div>
        </div>

        {{-- Footer --}}
        <div class="pesanan-footer">
            <div>
                <div class="pesanan-info"><i class="fa fa-credit-card"></i> {{ ucfirst($p->pembayaran) }}</div>
                <div class="pesanan-total">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</div>
            </div>
            <a href="/pesanan/{{ $p->id }}" class="detail-btn">Lihat Detail →</a>
        </div>
    </div>

    @empty
    <div class="empty">
        <i class="fa fa-box-open"></i>
        <h3>Belum Ada Pesanan</h3>
        <p>Yuk mulai belanja dan temukan produk favoritmu!</p>
        <a href="/toko" class="btn-shop">Mulai Belanja</a>
    </div>
    @endforelse

    <div style="margin-top:16px;">{{ $pesanan->links() }}</div>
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