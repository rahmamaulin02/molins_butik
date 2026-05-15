<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Molins Butik</title>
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

        .steps { display: flex; justify-content: center; gap: 0; padding: 20px 40px; background: white; border-bottom: 1px solid #fce4ec; }
        .step { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #bbb; }
        .step.active { color: #ec4899; font-weight: 500; }
        .step.done { color: #2e7d32; }
        .step-num { width: 24px; height: 24px; border-radius: 50%; border: 1px solid #bbb; display: flex; align-items: center; justify-content: center; font-size: 11px; }
        .step.active .step-num { background: #ec4899; color: white; border-color: #ec4899; }
        .step.done .step-num { background: #2e7d32; color: white; border-color: #2e7d32; }
        .step-divider { width: 40px; height: 1px; background: #f9a8d4; margin: 0 8px; }

        .container { max-width: 1000px; margin: 30px auto; padding: 0 40px; }
        .grid { display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start; }

        .form-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; margin-bottom: 16px; }
        .form-header { padding: 16px 20px; border-bottom: 1px solid #fce4ec; display: flex; align-items: center; gap: 10px; }
        .form-header-icon { width: 32px; height: 32px; border-radius: 50%; background: #fce4ec; display: flex; align-items: center; justify-content: center; color: #ec4899; font-size: 14px; }
        .form-header-title { font-size: 14px; font-weight: 500; color: #831843; }
        .form-body { padding: 20px; }

        label { display: block; font-size: 12px; font-weight: 500; color: #831843; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 10px 14px; border: 1px solid #f9a8d4; border-radius: 8px; font-size: 13px; font-family: 'Poppins', sans-serif; outline: none; transition: 0.2s; margin-bottom: 14px; background: white; }
        input:focus, select:focus, textarea:focus { border-color: #ec4899; box-shadow: 0 0 0 3px rgba(236,72,153,0.1); }
        textarea { resize: vertical; }

        .input-group { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        .payment-options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px; }
        .payment-opt { border: 1px solid #f9a8d4; border-radius: 10px; padding: 14px; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.2s; }
        .payment-opt:hover { border-color: #ec4899; background: #fff5f8; }
        .payment-opt input[type="radio"] { accent-color: #ec4899; width: 16px; height: 16px; margin: 0; }
        .payment-opt-info { }
        .payment-opt-name { font-size: 13px; font-weight: 500; color: #831843; }
        .payment-opt-desc { font-size: 11px; color: #be185d; }

        .summary-card { background: white; border-radius: 16px; border: 1px solid #fce4ec; overflow: hidden; position: sticky; top: 80px; }
        .summary-header { background: linear-gradient(135deg, #fce4ec, #f9a8d4); padding: 16px 20px; }
        .summary-title { font-family: 'Playfair Display', serif; font-size: 18px; color: #831843; }
        .summary-body { padding: 20px; }
        .order-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #fce4ec; }
        .order-item:last-of-type { border-bottom: none; }
        .order-img { width: 44px; height: 44px; border-radius: 8px; background: #fce4ec; display: flex; align-items: center; justify-content: center; font-size: 18px; overflow: hidden; flex-shrink: 0; }
        .order-img img { width: 100%; height: 100%; object-fit: cover; }
        .order-nama { font-size: 12px; font-weight: 500; color: #1a1a1a; }
        .order-qty { font-size: 11px; color: #999; }
        .order-harga { margin-left: auto; font-size: 12px; font-weight: 600; color: #ec4899; }
        .divider { border: none; border-top: 1px solid #fce4ec; margin: 12px 0; }
        .summary-row { display: flex; justify-content: space-between; font-size: 12px; color: #666; padding: 5px 0; }
        .summary-total { display: flex; justify-content: space-between; font-size: 16px; font-weight: 600; color: #831843; padding-top: 12px; margin-top: 8px; border-top: 2px solid #fce4ec; }
        .btn-order { display: block; width: 100%; padding: 14px; background: #ec4899; color: white; border: none; border-radius: 30px; font-size: 14px; font-weight: 500; cursor: pointer; text-align: center; margin-top: 16px; letter-spacing: 1px; font-family: 'Poppins', sans-serif; transition: 0.2s; }
        .btn-order:hover { background: #db2777; }
        .btn-back { display: block; text-align: center; margin-top: 10px; font-size: 12px; color: #9d174d; text-decoration: none; }
        .btn-back:hover { color: #ec4899; }

        .secure-badge { display: flex; align-items: center; gap: 6px; justify-content: center; margin-top: 12px; font-size: 11px; color: #9d174d; }

        .error-msg { background: #feecec; color: #c62828; padding: 10px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; border: 1px solid #ffcdd2; }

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
        
        /* BANK OPTIONS */
.bank-opt {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    border: 1px solid #f9a8d4;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.2s;
}
.bank-opt:hover { border-color: #ec4899; background: #fff5f8; }
.bank-opt input[type="radio"] { accent-color: #ec4899; width: 16px; height: 16px; margin: 0; flex-shrink: 0; }
.bank-logo {
    width: 64px; height: 40px;
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.bank-name { font-size: 13px; font-weight: 600; color: #831843; margin-bottom: 2px; }
.bank-norek { font-size: 12px; color: #374151; margin-bottom: 2px; }
.bank-atas { font-size: 11px; color: #999; }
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
    <div class="page-title">Checkout</div>
    <div class="page-sub">Lengkapi informasi pengirimanmu</div>
</div>

{{-- Steps --}}
<div class="steps">
    <div class="step done">
        <div class="step-num"><i class="fa fa-check" style="font-size:10px;"></i></div>
        <span>Keranjang</span>
    </div>
    <div class="step-divider"></div>
    <div class="step active">
        <div class="step-num">2</div>
        <span>Checkout</span>
    </div>
    <div class="step-divider"></div>
    <div class="step">
        <div class="step-num">3</div>
        <span>Konfirmasi</span>
    </div>
</div>

<div class="container">

    @if($errors->any())
    <div class="error-msg">
        @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
    </div>
    @endif

    <form method="POST" action="/checkout">
        @csrf
        <div class="grid">

            {{-- Form Kiri --}}
            <div>
                {{-- Info Pengiriman --}}
                <div class="form-card">
                    <div class="form-header">
                        <div class="form-header-icon"><i class="fa fa-map-marker-alt"></i></div>
                        <div class="form-header-title">Informasi Pengiriman</div>
                    </div>
                    <div class="form-body">
                        <label>Nama Penerima</label>
                        <input type="text" value="{{ Auth::user()->name }}" disabled style="background:#f9f9f9; color:#999;">

                        <div class="input-group">
                            <div>
                                <label>No. HP <span style="color:#ec4899;">*</span></label>
                                <input type="text" name="no_hp" value="{{ old('no_hp', Auth::user()->no_hp) }}" required placeholder="08xxxxxxxxxx">
                            </div>
                            <div>
                                <label>Metode Pengiriman</label>
                                <select style="margin-bottom:0;">
                                    <option>JNE Reguler</option>
                                    <option>J&T Express</option>
                                    <option>SiCepat</option>
                                </select>
                            </div>
                        </div>

                        <label>Alamat Lengkap <span style="color:#ec4899;">*</span></label>
                        <textarea name="alamat_kirim" rows="3" required placeholder="Jl. Nama Jalan No. XX, Kelurahan, Kecamatan, Kota">{{ old('alamat_kirim', Auth::user()->alamat) }}</textarea>

                        <label>Catatan untuk Penjual (opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Contoh: tolong dibungkus rapi ya...">{{ old('catatan') }}</textarea>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
<div class="form-card">
    <div class="form-header">
        <div class="form-header-icon"><i class="fa fa-credit-card"></i></div>
        <div class="form-header-title">Metode Pembayaran</div>
    </div>
    <div class="form-body">
        <div class="payment-options">
            <label class="payment-opt" onclick="showBank(true)">
                <input type="radio" name="pembayaran" value="transfer" checked>
                <div class="payment-opt-info">
                    <div class="payment-opt-name"><i class="fa fa-university"></i> Transfer Bank</div>
                    <div class="payment-opt-desc">BCA, Mandiri, BNI</div>
                </div>
            </label>
            <label class="payment-opt" onclick="showBank(false)">
                <input type="radio" name="pembayaran" value="cod">
                <div class="payment-opt-info">
                    <div class="payment-opt-name"><i class="fa fa-money-bill"></i> COD</div>
                    <div class="payment-opt-desc">Bayar di tempat</div>
                </div>
            </label>
        </div>

        {{-- PILIHAN BANK --}}
        <div id="bankSection" style="margin-top:4px;">
            <label>Pilih Bank Tujuan Transfer <span style="color:#ec4899;">*</span></label>
            <div style="display:flex; flex-direction:column; gap:10px;">

                <label class="bank-opt" id="bank-bca">
                    <input type="radio" name="bank" value="BCA" required>
                    <div class="bank-logo" style="background:#006fba;">
                        <span style="color:white; font-weight:700; font-size:14px;">BCA</span>
                    </div>
                    <div class="bank-info">
                        <div class="bank-name">Bank BCA</div>
                        <div class="bank-norek">No. Rek: <strong>1234567890</strong></div>
                        <div class="bank-atas">a.n. <strong>Molins Butik</strong></div>
                    </div>
                </label>

                <label class="bank-opt" id="bank-mandiri">
                    <input type="radio" name="bank" value="Mandiri">
                    <div class="bank-logo" style="background:#003d82;">
                        <span style="color:#f5a623; font-weight:700; font-size:13px;">Mandiri</span>
                    </div>
                    <div class="bank-info">
                        <div class="bank-name">Bank Mandiri</div>
                        <div class="bank-norek">No. Rek: <strong>0987654321</strong></div>
                        <div class="bank-atas">a.n. <strong>Molins Butik</strong></div>
                    </div>
                </label>

                <label class="bank-opt" id="bank-bni">
                    <input type="radio" name="bank" value="BNI">
                    <div class="bank-logo" style="background:#f47920;">
                        <span style="color:white; font-weight:700; font-size:14px;">BNI</span>
                    </div>
                    <div class="bank-info">
                        <div class="bank-name">Bank BNI</div>
                        <div class="bank-norek">No. Rek: <strong>1122334455</strong></div>
                        <div class="bank-atas">a.n. <strong>Molins Butik</strong></div>
                    </div>
                </label>

            </div>

            <div style="background:#fff8ec; border:1px solid #fcd34d; border-radius:8px; padding:12px 14px; margin-top:14px; font-size:12px; color:#92400e;">
                <i class="fa fa-info-circle" style="margin-right:6px;"></i>
                Setelah transfer, admin akan mengkonfirmasi pembayaranmu dalam 1x24 jam.
            </div>
        </div>

        {{-- PESAN COD --}}
        <div id="codSection" style="display:none; margin-top:4px;">
            <div style="background:#f0fdf4; border:1px solid #86efac; border-radius:8px; padding:12px 14px; font-size:12px; color:#166534;">
                <i class="fa fa-check-circle" style="margin-right:6px;"></i>
                Kamu akan membayar langsung saat barang tiba. Pastikan ada di tempat saat pengiriman.
            </div>
        </div>

    </div>
</div>

            {{-- Summary Kanan --}}
            <div class="summary-card">
                <div class="summary-header">
                    <div class="summary-title">Ringkasan Pesanan</div>
                </div>
                <div class="summary-body">
                    @foreach($items as $item)
                    <div class="order-item">
                        <div class="order-img">
                            @if($item->produk->foto)
                                <img src="{{ asset('storage/' . $item->produk->foto) }}">
                            @else
                                <span>👗</span>
                            @endif
                        </div>
                        <div>
                            <div class="order-nama">{{ $item->produk->nama }}</div>
                            <div class="order-qty">x{{ $item->qty }}</div>
                        </div>
                        <div class="order-harga">Rp {{ number_format($item->produk->harga * $item->qty, 0, ',', '.') }}</div>
                    </div>
                    @endforeach

                    <hr class="divider">

                    <div class="summary-row">
                        <span>Subtotal</span>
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

                    <button type="submit" class="btn-order">
                        <i class="fa fa-check-circle"></i> Buat Pesanan
                    </button>
                    <a href="/keranjang" class="btn-back">← Kembali ke Keranjang</a>

                    <div class="secure-badge">
                        <i class="fa fa-lock"></i> Transaksi aman & terlindungi
                    </div>
                </div>
            </div>

        </div>
    </form>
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
function showBank(isTransfer) {
    document.getElementById('bankSection').style.display = isTransfer ? 'block' : 'none';
    document.getElementById('codSection').style.display = isTransfer ? 'none' : 'block';

    const bankInputs = document.querySelectorAll('input[name="bank"]');
    bankInputs.forEach(i => i.required = isTransfer);
}
</script>

</body>
</html>