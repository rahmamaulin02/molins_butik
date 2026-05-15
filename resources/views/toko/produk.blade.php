<!DOCTYPE html>
<html>
<head>
    <title>Produk — Molins Butik</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: white; color: #1a1a1a; }

        .topbar {
            background: #f9c6d8;
            text-align: center;
            padding: 8px;
            font-size: 12px;
            color: #831843;
            font-weight: 500;
            letter-spacing: 1px;
        }
        .navbar {
            background: white;
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #fce4ec;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-left { display: flex; align-items: center; gap: 20px; }
        .nav-icon { color: #9d174d; font-size: 18px; cursor: pointer; }
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #831843;
            text-decoration: none;
            font-style: italic;
        }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-icon-btn {
            color: #9d174d;
            font-size: 16px;
            text-decoration: none;
            position: relative;
        }
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ec4899;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav-menu {
            background: white;
            border-bottom: 1px solid #fce4ec;
            display: flex;
            justify-content: center;
            gap: 32px;
            padding: 12px;
        }
        .nav-menu a {
            font-size: 13px;
            color: #9d174d;
            text-decoration: none;
            letter-spacing: 0.5px;
            transition: 0.2s;
        }
        .nav-menu a:hover, .nav-menu a.active { color: #ec4899; border-bottom: 1px solid #ec4899; padding-bottom: 2px; }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, #fce4ec, #f9a8d4);
            padding: 40px;
            text-align: center;
        }
        .page-header-tag { font-size: 12px; color: #be185d; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .page-header-title { font-family: 'Playfair Display', serif; font-size: 32px; color: #831843; margin-bottom: 8px; }
        .page-header-desc { font-size: 13px; color: #9d174d; }

        /* SECTION */
        .section { padding: 30px 40px; }

        /* FILTER */
        .filter-wrap { display: flex; gap: 8px; justify-content: center; margin-bottom: 24px; flex-wrap: wrap; }
        .filter-chip {
            padding: 6px 18px;
            border-radius: 20px;
            border: 1px solid #f9a8d4;
            background: white;
            color: #9d174d;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.2s;
        }
        .filter-chip:hover, .filter-chip.active { background: #ec4899; color: white; border-color: #ec4899; }

        .search-wrap { display: flex; justify-content: center; margin-bottom: 20px; }
        .search-input {
            display: flex;
            border: 1px solid #f9a8d4;
            border-radius: 25px;
            overflow: hidden;
            max-width: 360px;
            width: 100%;
        }
        .search-input input { flex: 1; padding: 9px 16px; border: none; outline: none; font-size: 13px; font-family: 'Poppins', sans-serif; }
        .search-input button { padding: 9px 18px; background: #ec4899; color: white; border: none; cursor: pointer; font-size: 13px; }

        /* PRODUK GRID */
        .produk-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .produk-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #fce4ec;
            transition: 0.3s;
            cursor: pointer;
        }
        .produk-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(236,72,153,0.15); }
        .produk-img {
            height: 220px;
            background: #fce4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
.produk-img img { width: 100%; height: 100%; object-fit: contain; padding: 8px; }        .produk-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #ec4899;
            color: white;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
        }
        .produk-info { padding: 12px 14px; }
        .produk-nama { font-size: 13px; font-weight: 500; color: #1a1a1a; margin-bottom: 4px; }
        .produk-harga { font-size: 14px; font-weight: 600; color: #ec4899; margin-bottom: 10px; }
        .produk-btn {
            display: block;
            width: 100%;
            padding: 7px;
            background: white;
            color: #831843;
            border: 1px solid #f9a8d4;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: 0.2s;
        }
        .produk-btn:hover { background: #ec4899; color: white; border-color: #ec4899; }

        /* FOOTER */
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 40px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
        }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 22px; color: #f9a8d4; margin-bottom: 12px; font-style: italic; }
        .footer-desc { font-size: 12px; color: #999; line-height: 1.7; }
        .footer-title { font-size: 13px; font-weight: 600; letter-spacing: 1px; margin-bottom: 14px; color: #f9a8d4; text-transform: uppercase; }
        .footer a { display: block; font-size: 12px; color: #999; text-decoration: none; margin-bottom: 8px; }
        .footer a:hover { color: #f9a8d4; }
        .footer-bottom { background: #111; text-align: center; padding: 14px; font-size: 11px; color: #666; }
    
        /* PAGINATION */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 20px;
}
.pagination svg {
    width: 12px;
    height: 12px;
}
.pagination span, .pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 12px;
    text-decoration: none;
    border: 1px solid #f9a8d4;
    color: #9d174d;
    transition: 0.2s;
}
.pagination .active span {
    background: #ec4899;
    color: white;
    border-color: #ec4899;
}
.pagination a:hover {
    background: #ec4899;
    color: white;
    border-color: #ec4899;
}
.pagination span[aria-disabled="true"] {
    opacity: 0.4;
    cursor: not-allowed;
}
    </style>
</head>
<body>

<div class="topbar">✦ GRATIS ONGKIR UNTUK PEMBELIAN DI ATAS Rp 300.000 ✦</div>

<nav class="navbar">
    <div class="nav-left">
        <i class="fa fa-search nav-icon"></i>
    </div>
    <a href="/toko" class="brand">Molins Butik</a>
    <div class="nav-right">
        <a href="/profil" class="nav-icon-btn"><i class="fa fa-user"></i></a>
        <a href="/keranjang" class="nav-icon-btn">
            <i class="fa fa-shopping-bag"></i>
            @php $cartCount = \App\Models\Keranjang::where('user_id', Auth::id())->sum('qty'); @endphp
            @if($cartCount > 0)
                <span class="cart-badge">{{ $cartCount }}</span>
            @endif
        </a>
    </div>
</nav>

<div class="nav-menu">
    <a href="/toko">Beranda</a>
    <a href="/toko/produk" class="active">Produk</a>
    <a href="/pesanan">Pesanan Saya</a>
<a href="/toko/lokasi">Lokasi</a>
<a href="/logout">Keluar</a>
</div>

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="page-header-tag">✦ Koleksi Lengkap Molins Butik</div>
    <div class="page-header-title">Semua Produk</div>
    <div class="page-header-desc">Temukan fashion favoritmu dari koleksi terlengkap kami</div>
</div>

{{-- PRODUK --}}
<div class="section">
    <div class="search-wrap">
        <form method="GET" action="/toko/produk" class="search-input">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk...">
            <button type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>

    <div class="filter-wrap">
        <a href="/toko/produk" class="filter-chip {{ !request('kategori') ? 'active' : '' }}">Semua</a>
        @foreach($kategoris as $k)
            <a href="/toko/produk?kategori={{ $k }}" class="filter-chip {{ request('kategori') == $k ? 'active' : '' }}">{{ $k }}</a>
        @endforeach
    </div>

    @if(request('kategori'))
    <div style="text-align:center; margin-bottom:16px; font-size:13px; color:#9d174d;">
        Menampilkan produk kategori: <strong>{{ request('kategori') }}</strong>
        <a href="/toko/produk" style="color:#ec4899; margin-left:8px;">✕ Reset</a>
    </div>
    @endif

    @if($produk->count() > 0)
    <div class="produk-grid">
        @foreach($produk as $p)
        <div class="produk-card">
            <div class="produk-img">
                @if($p->foto)
                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}">
                @else
                    <img src="{{ asset('storage/kategori/hero1.jpg') }}" alt="{{ $p->nama }}">
                @endif
                @if($p->kategori)
                    <span class="produk-badge">{{ $p->kategori }}</span>
                @endif
            </div>
            <div class="produk-info">
                <div class="produk-nama">{{ $p->nama }}</div>
                <div class="produk-harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                <a href="/toko/{{ $p->id }}" class="produk-btn">Lihat Detail</a>
            </div>
        </div>
        @endforeach
    </div>
<div style="margin-top:20px; text-align:center;">{{ $produk->links() }}</div>
    @else
    <div style="text-align:center; padding:60px; color:#be185d;">
        <i class="fa fa-box-open" style="font-size:40px; display:block; margin-bottom:12px;"></i>
        Tidak ada produk ditemukan.
    </div>
    @endif
</div>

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