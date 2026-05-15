<!DOCTYPE html>
<html>
<head>
    <title>Molins Butik</title>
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

        /* HERO */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 420px;
        }
        .hero-left {
            background: linear-gradient(135deg, #fce4ec, #f9a8d4);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
            position: relative;
            overflow: hidden;
        }
        .hero-left::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            top: -80px;
            right: -80px;
        }
        .hero-tag { font-size: 12px; color: #be185d; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 12px; }
        .hero-title { font-family: 'Playfair Display', serif; font-size: 36px; color: #831843; line-height: 1.2; margin-bottom: 16px; }
        .hero-title span { font-style: italic; color: #ec4899; }
        .hero-desc { font-size: 13px; color: #9d174d; margin-bottom: 24px; line-height: 1.6; }
        .hero-btn {
            display: inline-block;
            padding: 10px 28px;
            background: #831843;
            color: white;
            border-radius: 25px;
            font-size: 12px;
            letter-spacing: 1px;
            text-decoration: none;
            text-transform: uppercase;
            width: fit-content;
        }

        /* HERO SLIDESHOW */
        .hero-right {
            position: relative;
            overflow: hidden;
        }
        .hero-right::after {
            content: 'NEW COLLECTION';
            position: absolute;
            bottom: 20px;
            right: 0;
            background: #ec4899;
            color: white;
            font-size: 11px;
            padding: 8px 20px;
            letter-spacing: 2px;
            z-index: 10;
        }
        .slideshow {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }
        .slide.active { opacity: 1; }
        .slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .slide-dots {
            position: absolute;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            z-index: 10;
        }
        .slide-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: 0.3s;
        }
        .slide-dot.active { background: white; transform: scale(1.2); }

        /* TAGLINE */
        .tagline {
            text-align: center;
            padding: 40px 20px 20px;
        }
        .tagline-sub { font-size: 12px; color: #be185d; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .tagline-title { font-family: 'Playfair Display', serif; font-size: 28px; color: #831843; margin-bottom: 12px; }
        .tagline-desc { font-size: 13px; color: #9d174d; max-width: 500px; margin: 0 auto; line-height: 1.7; }

        /* KATEGORI */
        .section { padding: 30px 40px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 22px; color: #831843; text-align: center; margin-bottom: 6px; }
        .section-sub { font-size: 12px; color: #be185d; text-align: center; margin-bottom: 24px; }

        .kategori-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .kat-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 200px;
            background: #fce4ec;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }
        .kat-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
    background: #fce4ec;
            transition: transform 0.4s ease;
        }
        .kat-card:hover img { transform: scale(1.05); }
        .kat-overlay {
            position: relative;
            z-index: 1;
            background: rgba(131,24,67,0.75);
            width: 100%;
            padding: 10px;
            text-align: center;
        }
        .kat-name { color: white; font-size: 13px; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; }
        .kat-link { color: #f9a8d4; font-size: 11px; }

        /* PROMO BANNER */
        .promo-banner {
            margin: 10px 40px 30px;
            background: linear-gradient(135deg, #fce4ec, #f9a8d4);
            border-radius: 16px;
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            align-items: center;
        }
        .promo-tag { font-size: 11px; color: #be185d; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px; }
        .promo-title { font-family: 'Playfair Display', serif; font-size: 28px; color: #831843; margin-bottom: 8px; }
        .promo-title span { font-style: italic; }
        .promo-desc { font-size: 13px; color: #9d174d; margin-bottom: 20px; }
        .promo-btn {
            display: inline-block;
            padding: 10px 28px;
            border: 2px solid #831843;
            color: #831843;
            border-radius: 25px;
            font-size: 12px;
            letter-spacing: 1px;
            text-decoration: none;
            text-transform: uppercase;
        }
        .promo-imgs { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .promo-img {
            background: white;
            border-radius: 10px;
            height: 140px;
            overflow: hidden;
        }
        .promo-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;

        }

        /* PRODUK */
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
            height: 200px;
            background: #fce4ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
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

        /* MARQUEE */
        .marquee-wrap {
            background: #831843;
            padding: 10px 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .marquee-inner {
            display: inline-block;
            animation: marquee 20s linear infinite;
        }
        .marquee-inner span {
            color: white;
            font-size: 12px;
            letter-spacing: 2px;
            margin: 0 20px;
        }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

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
    width: 14px;
    height: 14px;
}
.pagination span, .pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 13px;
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

{{-- TOPBAR --}}
<div class="topbar">✦ GRATIS ONGKIR UNTUK PEMBELIAN DI ATAS Rp 300.000 ✦</div>

{{-- NAVBAR --}}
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

{{-- NAV MENU --}}
<div class="nav-menu">
    <a href="/toko" class="active">Beranda</a>
    <a href="/toko/produk">Produk</a>
<a href="/pesanan">Pesanan Saya</a>
<a href="/toko/lokasi">Lokasi</a>
<a href="/logout">Keluar</a>
</div>

{{-- HERO --}}
<div class="hero">
    <div class="hero-left">
        <div class="hero-tag">✦ Koleksi Terbaru 2026</div>
        <div class="hero-title">Fashion <span>Cantik</span><br>untuk Kamu</div>
        <div class="hero-desc">Temukan koleksi terbaik Molins Butik,<br>dipilih dengan penuh cinta untukmu.</div>
        <a href="#produk" class="hero-btn">Shop Now</a>
    </div>
    <div class="hero-right">
        <div class="slideshow">
            <div class="slide active">
                <img src="{{ asset('storage/kategori/hero1.jpg') }}" alt="Hero 1">
            </div>
            <div class="slide">
                <img src="{{ asset('storage/kategori/hero2.jpg') }}" alt="Hero 2">
            </div>
            <div class="slide">
                <img src="{{ asset('storage/kategori/hero3.jpg') }}" alt="Hero 3">
            </div>
            <div class="slide-dots">
                <div class="slide-dot active" onclick="goToSlide(0)"></div>
                <div class="slide-dot" onclick="goToSlide(1)"></div>
                <div class="slide-dot" onclick="goToSlide(2)"></div>
            </div>
        </div>
    </div>
</div>

{{-- TAGLINE --}}
<div class="tagline">
    <div class="tagline-sub">✦ Curated Fashion, Just for You ✦</div>
    <div class="tagline-title">Molins Butik</div>
    <div class="tagline-desc">Menghadirkan koleksi fashion terkini yang elegan dan feminin, dirancang untuk wanita modern yang percaya diri.</div>
</div>

{{-- KATEGORI --}}
<div class="section">
    <div class="section-title">Shop by Category</div>
    <div class="section-sub">Temukan gaya favoritmu</div>
    <div class="kategori-grid">
        @foreach([
            ['Dress',     'dress.jpg'],
            ['Atasan',    'atasan.jpg'],
            ['Bawahan',   'bawahan.jpg'],
            ['Outer',     'outer.jpg'],
            ['Aksesoris', 'aksesoris.jpg'],
            ['Semua',     'hero1.jpg'],
        ] as $k)
<a href="/toko?kategori={{ $k[0] == 'Semua' ? '' : $k[0] }}#produk" class="kat-card">            <img src="{{ asset('storage/kategori/' . $k[1]) }}" alt="{{ $k[0] }}">
            <div class="kat-overlay">
                <div class="kat-name">{{ $k[0] }}</div>
                <div class="kat-link">Shop {{ $k[0] }} →</div>
            </div>
        </a>
        @endforeach
    </div>
</div>

{{-- PROMO BANNER --}}
<div class="promo-banner">
    <div>
        <div class="promo-tag">✦ Fashion + Style</div>
        <div class="promo-title">Tampil <span>Memukau</span><br>Setiap Hari</div>
        <div class="promo-desc">Tag kami di Instagram @molinssbutik<br>untuk tampil di halaman kami!</div>
        <a href="/toko" class="promo-btn">Shop Now!</a>
    </div>
    <div class="promo-imgs">
        <div class="promo-img"><img src="{{ asset('storage/kategori/dress.jpg') }}" alt="Dress"></div>
        <div class="promo-img"><img src="{{ asset('storage/kategori/atasan.jpg') }}" alt="Atasan"></div>
        <div class="promo-img"><img src="{{ asset('storage/kategori/outer.jpg') }}" alt="Outer"></div>
        <div class="promo-img"><img src="{{ asset('storage/kategori/aksesoris.jpg') }}" alt="Aksesoris"></div>
    </div>
</div>

{{-- PRODUK TERBARU --}}
<div class="section" id="produk">
    <div class="section-title">Just Dropped</div>
    <div class="section-sub">Koleksi terbaru — dapatkan sebelum kehabisan!</div>

    <div class="search-wrap">
        <form method="GET" action="/toko" class="search-input">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk...">
            <button type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>

    <div class="filter-wrap">
        <a href="/toko" class="filter-chip {{ !request('kategori') ? 'active' : '' }}">Semua</a>
        @foreach($kategoris as $k)
            <a href="/toko?kategori={{ $k }}" class="filter-chip {{ request('kategori') == $k ? 'active' : '' }}">{{ $k }}</a>
        @endforeach
    </div>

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
<div style="margin-top:20px; text-align:center;">
    {{ $produk->links('pagination::simple-tailwind') }}
</div>    
@else
    <div style="text-align:center; padding:60px; color:#be185d;">
        <i class="fa fa-box-open" style="font-size:40px; display:block; margin-bottom:12px;"></i>
        Tidak ada produk ditemukan.
    </div>
    @endif
</div>

{{-- MARQUEE --}}
<div class="marquee-wrap">
    <div class="marquee-inner">
        <span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span><span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span><span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span>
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

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slide-dot');

    function goToSlide(n) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        currentSlide = n;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }

    setInterval(nextSlide, 3500);
</script>

</body>
</html>