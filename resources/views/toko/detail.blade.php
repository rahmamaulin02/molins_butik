<!DOCTYPE html>
<html>
<head>
    <title>{{ $produk->nama }} - Molins Butik</title>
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

        .container { max-width: 1100px; margin: 0 auto; padding: 30px 40px; }

        /* BREADCRUMB */
        .breadcrumb { font-size: 12px; color: #999; margin-bottom: 24px; }
        .breadcrumb a { color: #9d174d; text-decoration: none; }
        .breadcrumb span { margin: 0 6px; }

        /* DETAIL GRID */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin-bottom: 50px; }

        /* GAMBAR */
        .img-wrap { border-radius: 16px; overflow: hidden; background: #fce4ec; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; position: relative; }
        .img-wrap img { width: 100%; height: 100%; object-fit: contain; }

        /* INFO */
        .detail-info { padding: 10px 0; }
        .detail-kategori { color: #ec4899; font-size: 12px; letter-spacing: 1px; margin-bottom: 8px; }
        .detail-nama { font-family: 'Playfair Display', serif; font-size: 30px; color: #831843; margin-bottom: 16px; line-height: 1.2; }
        .detail-harga { font-size: 28px; font-weight: 600; color: #ec4899; margin-bottom: 24px; }

        /* WARNA */
        .option-label { font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 10px; }
        .warna-wrap { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
        .warna-chip {
            padding: 6px 16px; border-radius: 20px;
            border: 1px solid #f9a8d4; background: white;
            color: #9d174d; font-size: 12px; cursor: pointer;
            transition: 0.2s;
        }
        .warna-chip:hover, .warna-chip.active {
            background: #ec4899; color: white; border-color: #ec4899;
        }

        /* UKURAN */
        .ukuran-wrap { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
        .ukuran-chip {
            width: 44px; height: 44px; border-radius: 8px;
            border: 1px solid #f9a8d4; background: white;
            color: #9d174d; font-size: 13px; font-weight: 500;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; transition: 0.2s;
        }
        .ukuran-chip:hover, .ukuran-chip.active {
            background: #831843; color: white; border-color: #831843;
        }

        /* QTY */
        .qty-wrap { display: flex; align-items: center; gap: 0; margin-bottom: 24px; border: 1px solid #f9a8d4; border-radius: 30px; width: fit-content; overflow: hidden; }
        .qty-btn { width: 40px; height: 40px; border: none; background: white; color: #ec4899; cursor: pointer; font-size: 18px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .qty-btn:hover { background: #fce4ec; }
        .qty-num { width: 50px; text-align: center; font-weight: 600; font-size: 15px; }

        /* TOMBOL */
        .btn-cart {
            width: 100%; padding: 14px;
            background: #ec4899; color: white;
            border: none; border-radius: 30px;
            font-size: 14px; font-weight: 500;
            cursor: pointer; transition: 0.3s;
            letter-spacing: 0.5px;
        }
        .btn-cart:hover { background: #831843; }

        /* STOK INFO */
        .stok-info { font-size: 12px; color: #999; margin-bottom: 20px; }
        .stok-info span { color: #10b981; font-weight: 500; }

        /* DESKRIPSI TAB */
        .tab-wrap { margin-top: 50px; border-bottom: 1px solid #fce4ec; display: flex; gap: 0; }
        .tab-btn {
            padding: 12px 24px; font-size: 13px; font-weight: 500;
            color: #999; cursor: pointer; border: none; background: none;
            border-bottom: 2px solid transparent; transition: 0.2s;
        }
        .tab-btn.active { color: #831843; border-bottom-color: #ec4899; }
        .tab-content { padding: 24px 0; display: none; }
        .tab-content.active { display: block; }
        .deskripsi-text { font-size: 14px; color: #374151; line-height: 1.8; }

        /* DETAIL TABLE */
        .detail-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .detail-table td { padding: 10px 14px; border-bottom: 1px solid #fce4ec; }
        .detail-table td:first-child { color: #999; width: 140px; }
        .detail-table td:last-child { color: #1a1a1a; font-weight: 500; }

        /* RELATED */
        .related-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 20px; }
        .related-card { border-radius: 12px; border: 1px solid #fce4ec; background: white; text-decoration: none; color: inherit; overflow: hidden; transition: 0.3s; }
        .related-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(236,72,153,0.15); }
        .related-img { height: 160px; background: #fce4ec; overflow: hidden; }
        .related-img img { width: 100%; height: 100%; object-fit: contain; }

        .success-msg { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c8e6c9; font-size: 13px; }
        .divider { border: none; border-top: 1px solid #fce4ec; margin: 40px 0; }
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
    <a href="/logout">Keluar</a>
</div>

<div class="container">

    @if(session('success'))
        <div class="success-msg"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    {{-- BREADCRUMB --}}
    <div class="breadcrumb">
        <a href="/toko">Beranda</a><span>›</span>
        <a href="/toko/produk?kategori={{ $produk->kategori }}">{{ $produk->kategori }}</a><span>›</span>
        {{ $produk->nama }}
    </div>

    {{-- DETAIL UTAMA --}}
    <div class="detail-grid">

        {{-- FOTO --}}
        <div class="img-wrap">
            @if($produk->foto)
                <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama }}">
            @else
                <span style="font-size:100px;">👗</span>
            @endif
        </div>

        {{-- INFO --}}
        <div class="detail-info">
            <div class="detail-kategori">✦ {{ $produk->kategori }}</div>
            <h1 class="detail-nama">{{ $produk->nama }}</h1>
            <div class="detail-harga">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>

            @if($produk->stok > 0)
            <form method="POST" action="/keranjang/tambah">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">

                {{-- WARNA --}}
                @if($produk->warna)
                @php $warnaList = array_map('trim', explode(',', $produk->warna)); @endphp
                <div class="option-label">Warna: <strong id="warnaSelected">{{ $warnaList[0] }}</strong></div>
                <div class="warna-wrap">
                    @foreach($warnaList as $i => $w)
                        <div class="warna-chip {{ $i == 0 ? 'active' : '' }}" onclick="pilihWarna(this, '{{ $w }}')">{{ $w }}</div>
                    @endforeach
                </div>
                <input type="hidden" name="warna" id="warnaInput" value="{{ $warnaList[0] }}">
                @endif

                {{-- UKURAN --}}
                @if($produk->ukuran)
                @php $ukuranList = array_map('trim', explode(',', $produk->ukuran)); @endphp
                <div class="option-label">Ukuran: <strong id="ukuranSelected">{{ $ukuranList[0] }}</strong></div>
                <div class="ukuran-wrap">
                    @foreach($ukuranList as $i => $u)
                        <div class="ukuran-chip {{ $i == 0 ? 'active' : '' }}" onclick="pilihUkuran(this, '{{ $u }}')">{{ $u }}</div>
                    @endforeach
                </div>
                <input type="hidden" name="ukuran" id="ukuranInput" value="{{ $ukuranList[0] }}">
                @endif

                {{-- QTY --}}
                <div class="option-label">Jumlah:</div>
                <div class="qty-wrap">
                    <button type="button" class="qty-btn" onclick="kurang()">−</button>
                    <span class="qty-num" id="qtyDisplay">1</span>
                    <button type="button" class="qty-btn" onclick="tambah({{ $produk->stok }})">+</button>
                </div>
                <input type="hidden" name="qty" id="qtyInput" value="1">

                <div class="stok-info">Stok tersedia: <span>{{ $produk->stok }} pcs</span></div>

                <button type="submit" class="btn-cart">
                    <i class="fa fa-shopping-bag" style="margin-right:8px;"></i> Tambah ke Keranjang
                </button>
            </form>
            @else
                <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:8px; font-size:13px;">
                    ✕ Stok Habis
                </div>
            @endif
        </div>
    </div>

    {{-- TAB DESKRIPSI --}}
    <div class="tab-wrap">
        <button class="tab-btn active" onclick="showTab('deskripsi')">Deskripsi</button>
        <button class="tab-btn" onclick="showTab('detail')">Detail Produk</button>
    </div>

    <div class="tab-content active" id="tab-deskripsi">
        <div class="deskripsi-text">
            {{ $produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.' }}
        </div>
    </div>

    <div class="tab-content" id="tab-detail">
        <table class="detail-table">
            <tr><td>Nama Produk</td><td>{{ $produk->nama }}</td></tr>
            <tr><td>Kategori</td><td>{{ $produk->kategori }}</td></tr>
            @if($produk->warna)
            <tr><td>Warna</td><td>{{ $produk->warna }}</td></tr>
            @endif
            @if($produk->ukuran)
            <tr><td>Ukuran</td><td>{{ $produk->ukuran }}</td></tr>
            @endif
            <tr><td>Stok</td><td>{{ $produk->stok }} pcs</td></tr>
            <tr><td>Harga</td><td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <hr class="divider">

    {{-- PRODUK SERUPA --}}
    @if($related->count() > 0)
    <div>
        <h3 style="font-family:'Playfair Display',serif; color:#831843; margin-bottom:6px;">Produk Serupa</h3>
        <p style="font-size:12px; color:#be185d; margin-bottom:20px;">Mungkin kamu juga suka ini</p>
        <div class="related-grid">
            @foreach($related as $r)
            <a href="/toko/{{ $r->id }}" class="related-card">
                <div class="related-img">
                    @if($r->foto)
                        <img src="{{ asset('storage/' . $r->foto) }}" alt="{{ $r->nama }}">
                    @else
                        <span style="font-size:50px;">👗</span>
                    @endif
                </div>
                <div style="padding:10px 12px;">
                    <div style="font-size:12px; margin-bottom:4px; color:#1a1a1a;">{{ $r->nama }}</div>
                    <div style="color:#ec4899; font-weight:600; font-size:13px;">Rp {{ number_format($r->harga, 0, ',', '.') }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
function tambah(max) {
    let qty = parseInt(document.getElementById('qtyDisplay').innerText);
    if (qty < max) { qty++; document.getElementById('qtyDisplay').innerText = qty; document.getElementById('qtyInput').value = qty; }
}
function kurang() {
    let qty = parseInt(document.getElementById('qtyDisplay').innerText);
    if (qty > 1) { qty--; document.getElementById('qtyDisplay').innerText = qty; document.getElementById('qtyInput').value = qty; }
}
function pilihWarna(el, val) {
    document.querySelectorAll('.warna-chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('warnaInput').value = val;
    document.getElementById('warnaSelected').innerText = val;
}
function pilihUkuran(el, val) {
    document.querySelectorAll('.ukuran-chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('ukuranInput').value = val;
    document.getElementById('ukuranSelected').innerText = val;
}
function showTab(tab) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    event.target.classList.add('active');
}
</script>
</body>
</html>