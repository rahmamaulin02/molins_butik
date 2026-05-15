<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan - Molins Butik</title>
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
        .container { max-width: 800px; margin: 30px auto; padding: 0 40px 40px; }
        .back-btn { display: inline-flex; align-items: center; gap: 6px; color: #ec4899; text-decoration: none; font-size: 13px; margin-bottom: 20px; transition: 0.2s; }
        .back-btn:hover { color: #db2777; }
        .card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; margin-bottom: 16px; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid #fce4ec; display: flex; align-items: center; gap: 10px; background: #fff9fb; }
        .card-header-icon { width: 34px; height: 34px; border-radius: 50%; background: #fce4ec; display: flex; align-items: center; justify-content: center; color: #ec4899; font-size: 14px; flex-shrink: 0; }
        .card-header-title { font-size: 14px; font-weight: 500; color: #831843; flex: 1; }
        .card-body { padding: 20px; }
        .status-badge { padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; }
        .status-menunggu { background: #fff3e0; color: #e65100; }
        .status-diproses { background: #e3f2fd; color: #1565c0; }
        .status-dikirim { background: #f3e5f5; color: #6a1b9a; }
        .status-selesai { background: #e8f5e9; color: #2e7d32; }
        .status-dibatalkan { background: #feecec; color: #c62828; }
        .info-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #fce4ec; font-size: 13px; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #9d174d; font-size: 12px; min-width: 130px; }
        .info-value { color: #1a1a1a; text-align: right; max-width: 60%; }
        .timeline { display: flex; align-items: center; padding: 16px 20px; background: #fff9fb; border-bottom: 1px solid #fce4ec; }
        .tl-step { display: flex; flex-direction: column; align-items: center; gap: 6px; flex: 1; }
        .tl-dot { width: 28px; height: 28px; border-radius: 50%; border: 2px solid #f9a8d4; background: white; display: flex; align-items: center; justify-content: center; font-size: 10px; }
        .tl-dot.done { background: #ec4899; border-color: #ec4899; color: white; }
        .tl-dot.current { background: white; border-color: #ec4899; border-width: 3px; box-shadow: 0 0 0 4px rgba(236,72,153,0.15); }
        .tl-label { font-size: 10px; color: #be185d; text-align: center; font-weight: 500; }
        .tl-line { flex: 1; height: 2px; background: #f9a8d4; margin-bottom: 22px; }
        .tl-line.done { background: #ec4899; }
        .product-item { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #fce4ec; }
        .product-item:last-child { border-bottom: none; }
        .product-img { width: 70px; height: 70px; border-radius: 10px; overflow: hidden; background: #fce4ec; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 28px; }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .product-info { flex: 1; }
        .product-nama { font-size: 14px; font-weight: 500; color: #1a1a1a; margin-bottom: 4px; }
        .product-kat { font-size: 11px; color: #ec4899; background: #fce7f3; padding: 2px 8px; border-radius: 10px; display: inline-block; margin-bottom: 4px; }
        .product-qty { font-size: 12px; color: #999; }
        .product-harga { font-size: 14px; font-weight: 600; color: #ec4899; text-align: right; }
        .total-section { border-top: 2px solid #fce4ec; padding-top: 14px; margin-top: 6px; }
        .total-row { display: flex; justify-content: space-between; font-size: 13px; color: #666; padding: 5px 0; }
        .grand-total { display: flex; justify-content: space-between; font-size: 18px; font-weight: 600; color: #831843; padding-top: 10px; margin-top: 6px; border-top: 1px solid #fce4ec; }
        .grand-total span:last-child { color: #ec4899; }
        .action-btns { display: flex; gap: 10px; margin-top: 20px; }
        .btn-primary { flex: 1; padding: 12px; background: #ec4899; color: white; border: none; border-radius: 25px; font-size: 13px; font-weight: 500; cursor: pointer; text-align: center; text-decoration: none; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-primary:hover { background: #db2777; }
        .btn-secondary { flex: 1; padding: 12px; background: white; color: #831843; border: 1px solid #f9a8d4; border-radius: 25px; font-size: 13px; cursor: pointer; text-align: center; text-decoration: none; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-secondary:hover { background: #fce4ec; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; border: 1px solid #a7f3d0; display: flex; align-items: center; gap: 8px; }
        .alert-error { background: #feecec; color: #c62828; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; border: 1px solid #ffcdd2; display: flex; align-items: center; gap: 8px; }

        /* Upload Bukti Transfer */
        .upload-section { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 12px; padding: 20px; }
        .upload-title { font-size: 14px; font-weight: 600; color: #92400e; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
        .upload-desc { font-size: 12px; color: #b45309; margin-bottom: 16px; line-height: 1.6; }
        .upload-box { border: 2px dashed #fcd34d; border-radius: 10px; padding: 20px; text-align: center; cursor: pointer; transition: 0.2s; background: white; position: relative; }
        .upload-box:hover { border-color: #f59e0b; background: #fffbeb; }
        .upload-box input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-icon { font-size: 28px; margin-bottom: 8px; color: #f59e0b; }
        .upload-text { font-size: 13px; color: #92400e; font-weight: 500; }
        .upload-hint { font-size: 11px; color: #b45309; margin-top: 4px; }
        .btn-upload { display: block; width: 100%; padding: 12px; background: #f59e0b; color: white; border: none; border-radius: 25px; font-size: 13px; font-weight: 500; cursor: pointer; margin-top: 14px; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-upload:hover { background: #d97706; }
        .bukti-uploaded { border: 1px solid #86efac; border-radius: 10px; padding: 14px; background: #f0fdf4; display: flex; align-items: center; gap: 14px; }
        .bukti-img { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; border: 1px solid #bbf7d0; flex-shrink: 0; cursor: pointer; }
        .bukti-info { flex: 1; }
        .bukti-status { font-size: 12px; font-weight: 600; color: #166534; margin-bottom: 4px; }
        .bukti-hint { font-size: 11px; color: #4ade80; }
        .btn-reupload { font-size: 11px; color: #059669; background: none; border: 1px solid #86efac; padding: 4px 10px; border-radius: 20px; cursor: pointer; margin-top: 6px; font-family: 'Poppins', sans-serif; }

        /* Status Bayar Badge */
        .pay-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .pay-belum { background: #feecec; color: #c62828; }
        .pay-menunggu { background: #fff3e0; color: #e65100; }
        .pay-sudah { background: #e8f5e9; color: #2e7d32; }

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

        /* Modal preview gambar */
        .img-modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 999; align-items: center; justify-content: center; }
        .img-modal.active { display: flex; }
        .img-modal img { max-width: 90vw; max-height: 90vh; border-radius: 12px; }
        .img-modal-close { position: absolute; top: 20px; right: 20px; color: white; font-size: 28px; cursor: pointer; }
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
    <div class="page-title">Detail Pesanan</div>
    <div class="page-sub">{{ $pesanan->kode_pesanan }}</div>
</div>

<div class="container">
    <a href="/pesanan" class="back-btn"><i class="fa fa-arrow-left"></i> Kembali ke Pesanan</a>

    @if(session('success'))
        <div class="alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    {{-- Status & Timeline --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa fa-truck"></i></div>
            <div class="card-header-title">Status Pesanan</div>
            <span class="status-badge status-{{ $pesanan->status }}">
                @if($pesanan->status == 'menunggu') <i class="fa fa-clock"></i>
                @elseif($pesanan->status == 'diproses') <i class="fa fa-cog fa-spin"></i>
                @elseif($pesanan->status == 'dikirim') <i class="fa fa-truck"></i>
                @elseif($pesanan->status == 'selesai') <i class="fa fa-check-circle"></i>
                @else <i class="fa fa-times-circle"></i>
                @endif
                {{ ucfirst($pesanan->status) }}
            </span>
        </div>

        @php
            $steps = ['menunggu', 'diproses', 'dikirim', 'selesai'];
            $currentIdx = array_search($pesanan->status, $steps);
        @endphp

        @if($pesanan->status != 'dibatalkan')
        <div class="timeline">
            @foreach($steps as $i => $step)
                <div class="tl-step">
                    <div class="tl-dot {{ $i < $currentIdx ? 'done' : ($i == $currentIdx ? 'current' : '') }}">
                        @if($i < $currentIdx)<i class="fa fa-check"></i>@endif
                    </div>
                    <div class="tl-label">{{ ucfirst($step) }}</div>
                </div>
                @if($i < count($steps) - 1)
                    <div class="tl-line {{ $i < $currentIdx ? 'done' : '' }}"></div>
                @endif
            @endforeach
        </div>
        @endif
    </div>

    {{-- SECTION UPLOAD BUKTI TRANSFER --}}
    @if($pesanan->pembayaran === 'transfer')
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa fa-university"></i></div>
            <div class="card-header-title">Pembayaran Transfer</div>
            @if($pesanan->status_bayar === 'belum_bayar')
                <span class="pay-badge pay-belum"><i class="fa fa-times-circle"></i> Belum Bayar</span>
            @elseif($pesanan->status_bayar === 'menunggu_konfirmasi')
                <span class="pay-badge pay-menunggu"><i class="fa fa-clock"></i> Menunggu Konfirmasi</span>
            @else
                <span class="pay-badge pay-sudah"><i class="fa fa-check-circle"></i> Pembayaran Dikonfirmasi</span>
            @endif
        </div>
        <div class="card-body">

            {{-- Info rekening tujuan --}}
            <div style="background:#f9f9f9; border-radius:10px; padding:14px; margin-bottom:16px; font-size:13px;">
                <div style="font-weight:600; color:#831843; margin-bottom:10px;"><i class="fa fa-info-circle"></i> Rekening Tujuan Transfer</div>
                @if($pesanan->bank === 'BCA')
                <div style="display:flex; align-items:center; gap:12px; padding:8px 0;">
                    <div style="background:#006fba; color:white; font-weight:700; font-size:13px; padding:6px 14px; border-radius:6px;">BCA</div>
                    <div>
                        <div style="font-weight:600;">No. Rek: <span style="color:#ec4899;">1234567890</span></div>
                        <div style="font-size:12px; color:#999;">a.n. Molins Butik</div>
                    </div>
                </div>
                @elseif($pesanan->bank === 'Mandiri')
                <div style="display:flex; align-items:center; gap:12px; padding:8px 0;">
                    <div style="background:#003d82; color:#f5a623; font-weight:700; font-size:13px; padding:6px 10px; border-radius:6px;">Mandiri</div>
                    <div>
                        <div style="font-weight:600;">No. Rek: <span style="color:#ec4899;">0987654321</span></div>
                        <div style="font-size:12px; color:#999;">a.n. Molins Butik</div>
                    </div>
                </div>
                @elseif($pesanan->bank === 'BNI')
                <div style="display:flex; align-items:center; gap:12px; padding:8px 0;">
                    <div style="background:#f47920; color:white; font-weight:700; font-size:13px; padding:6px 14px; border-radius:6px;">BNI</div>
                    <div>
                        <div style="font-weight:600;">No. Rek: <span style="color:#ec4899;">1122334455</span></div>
                        <div style="font-size:12px; color:#999;">a.n. Molins Butik</div>
                    </div>
                </div>
                @endif
                <div style="margin-top:10px; padding-top:10px; border-top:1px solid #eee; display:flex; justify-content:space-between; font-size:13px;">
                    <span style="color:#999;">Jumlah Transfer</span>
                    <strong style="color:#ec4899;">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
                </div>
            </div>

            {{-- Upload / Tampilkan Bukti --}}
            @if($pesanan->status_bayar === 'sudah_bayar')
                {{-- Sudah dikonfirmasi admin --}}
                <div style="background:#e8f5e9; border:1px solid #a5d6a7; border-radius:10px; padding:14px; display:flex; align-items:center; gap:12px;">
                    <i class="fa fa-check-circle" style="font-size:24px; color:#2e7d32;"></i>
                    <div>
                        <div style="font-weight:600; color:#2e7d32; font-size:14px;">Pembayaran Telah Dikonfirmasi</div>
                        <div style="font-size:12px; color:#4caf50; margin-top:2px;">Admin sudah memverifikasi pembayaranmu. Pesanan sedang diproses.</div>
                    </div>
                </div>
                @if($pesanan->bukti_transfer)
                <div style="margin-top:12px; text-align:center;">
                    <div style="font-size:12px; color:#999; margin-bottom:8px;">Bukti transfer yang diunggah:</div>
                    <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                         style="max-width:200px; border-radius:10px; border:1px solid #a5d6a7; cursor:pointer;"
                         onclick="openModal(this.src)">
                </div>
                @endif

            @elseif($pesanan->bukti_transfer && $pesanan->status_bayar === 'menunggu_konfirmasi')
                {{-- Sudah upload, menunggu konfirmasi --}}
                <div class="bukti-uploaded">
                    <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                         class="bukti-img"
                         onclick="openModal(this.src)">
                    <div class="bukti-info">
                        <div class="bukti-status"><i class="fa fa-clock"></i> Bukti Terkirim — Menunggu Konfirmasi Admin</div>
                        <div style="font-size:12px; color:#666; margin-top:4px;">
                            Admin akan mengkonfirmasi pembayaranmu dalam 1x24 jam. Klik gambar untuk memperbesar.
                        </div>
                        <button class="btn-reupload" onclick="document.getElementById('reuploadSection').style.display='block'; this.style.display='none';">
                            <i class="fa fa-redo"></i> Upload Ulang
                        </button>
                    </div>
                </div>
                <div id="reuploadSection" style="display:none; margin-top:12px;">
                    <form method="POST" action="/pesanan/{{ $pesanan->id }}/upload-bukti" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-box" style="margin-bottom:10px;">
                            <input type="file" name="bukti_transfer" accept="image/*" onchange="previewImage(event)" required>
                            <div class="upload-icon">📎</div>
                            <div class="upload-text">Pilih foto bukti transfer baru</div>
                            <div class="upload-hint">Format: JPG, PNG · Maks 2MB</div>
                        </div>
                        <img id="preview" src="" style="display:none; max-width:100%; border-radius:8px; margin-bottom:10px;">
                        <button type="submit" class="btn-upload"><i class="fa fa-upload"></i> Upload Bukti Baru</button>
                    </form>
                </div>

            @else
                {{-- Belum upload sama sekali --}}
                <div class="upload-section">
                    <div class="upload-title"><i class="fa fa-upload"></i> Upload Bukti Transfer</div>
                    <div class="upload-desc">
                        Silakan transfer sejumlah <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
                        ke rekening di atas, lalu upload foto/screenshot bukti transfermu agar admin dapat mengkonfirmasi pesananmu.
                    </div>
                    <form method="POST" action="/pesanan/{{ $pesanan->id }}/upload-bukti" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-box">
                            <input type="file" name="bukti_transfer" accept="image/*" onchange="previewImage(event)" required>
                            <div class="upload-icon">📷</div>
                            <div class="upload-text">Klik untuk pilih foto bukti transfer</div>
                            <div class="upload-hint">Format: JPG, PNG · Maks 2MB</div>
                        </div>
                        <img id="preview" src="" style="display:none; max-width:100%; border-radius:8px; margin-top:10px; margin-bottom:4px;">
                        <button type="submit" class="btn-upload"><i class="fa fa-paper-plane"></i> Kirim Bukti Transfer</button>
                    </form>
                </div>
            @endif

        </div>
    </div>
    @endif

    {{-- Info Pesanan --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa fa-receipt"></i></div>
            <div class="card-header-title">Informasi Pesanan</div>
        </div>
        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Kode Pesanan</span>
                <span class="info-value" style="font-weight:600; color:#831843;">{{ $pesanan->kode_pesanan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Pesan</span>
                <span class="info-value">{{ $pesanan->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Metode Pembayaran</span>
                <span class="info-value">{{ ucfirst($pesanan->pembayaran) }}{{ $pesanan->bank ? ' — ' . $pesanan->bank : '' }}</span>
            </div>
            @if($pesanan->catatan)
            <div class="info-row">
                <span class="info-label">Catatan</span>
                <span class="info-value">{{ $pesanan->catatan }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Info Pengiriman --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa fa-map-marker-alt"></i></div>
            <div class="card-header-title">Informasi Pengiriman</div>
        </div>
        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Penerima</span>
                <span class="info-value">{{ $pesanan->user->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. HP</span>
                <span class="info-value">{{ $pesanan->no_hp }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value">{{ $pesanan->alamat_kirim }}</span>
            </div>
        </div>
    </div>

    {{-- Detail Produk --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa fa-box"></i></div>
            <div class="card-header-title">Produk yang Dipesan</div>
        </div>
        <div class="card-body">
            @foreach($pesanan->details as $d)
            <div class="product-item">
                <div class="product-img">
                    @if($d->produk->foto)
                        <img src="{{ asset('storage/' . $d->produk->foto) }}">
                    @else
                        <span>👗</span>
                    @endif
                </div>
                <div class="product-info">
                    <div class="product-nama">{{ $d->produk->nama }}</div>
                    @if($d->produk->kategori)
                        <span class="product-kat">{{ $d->produk->kategori }}</span>
                    @endif
                    <div class="product-qty">{{ $d->qty }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</div>
                </div>
                <div class="product-harga">Rp {{ number_format($d->harga * $d->qty, 0, ',', '.') }}</div>
            </div>
            @endforeach

            <div class="total-section">
                <div class="total-row">
                    <span>Subtotal ({{ $pesanan->details->sum('qty') }} item)</span>
                    <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
                <div class="grand-total">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="action-btns">
        <a href="/toko" class="btn-primary"><i class="fa fa-shopping-bag"></i> Belanja Lagi</a>
        <a href="/pesanan" class="btn-secondary"><i class="fa fa-list"></i> Semua Pesanan</a>
    </div>
</div>

{{-- Modal Preview Gambar --}}
<div class="img-modal" id="imgModal" onclick="closeModal()">
    <span class="img-modal-close" onclick="closeModal()"><i class="fa fa-times"></i></span>
    <img id="modalImg" src="">
</div>

<div class="marquee-wrap">
    <div class="marquee-inner">
        <span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span><span>✦ MOLINS BUTIK</span><span>✦ FASHION & STYLE</span><span>✦ KOLEKSI TERBARU</span><span>✦ FREE ONGKIR</span>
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
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
function openModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('imgModal').classList.add('active');
}
function closeModal() {
    document.getElementById('imgModal').classList.remove('active');
}
</script>
</body>
</html>