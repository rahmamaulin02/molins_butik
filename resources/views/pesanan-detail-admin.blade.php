@extends('layout')

@section('content')
<div style="margin-bottom:20px;">
    <a href="/admin/pesanan" style="color:#9d174d; font-size:13px; text-decoration:none;">← Kembali ke Pesanan</a>
</div>

@if(session('success'))
    <div style="background:#d1fae5; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:13px; display:flex; align-items:center; gap:8px;">
        <i class="fa fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:13px; display:flex; align-items:center; gap:8px;">
        <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div style="display:grid; grid-template-columns: 1fr 340px; gap:20px;">

    {{-- KIRI --}}
    <div>
        {{-- INFO PESANAN --}}
        <div class="card-box" style="margin-bottom:20px;">
            <div class="card-title">📦 Detail Pesanan</div>
            <div class="info-row"><span>Kode Pesanan</span><strong>{{ $pesanan->kode_pesanan }}</strong></div>
            <div class="info-row"><span>Tanggal</span><span>{{ $pesanan->created_at->format('d M Y, H:i') }}</span></div>
            <div class="info-row">
                <span>Metode Pembayaran</span>
                <span>{{ ucfirst($pesanan->pembayaran) }}{{ $pesanan->bank ? ' — ' . $pesanan->bank : '' }}</span>
            </div>
            <div class="info-row">
                <span>Status Pembayaran</span>
                @if($pesanan->pembayaran === 'cod')
                    <span class="badge badge-selesai">✅ COD (Bayar di Tempat)</span>
                @elseif($pesanan->status_bayar === 'belum_bayar')
                    <span class="badge badge-dibatalkan">❌ Belum Upload Bukti</span>
                @elseif($pesanan->status_bayar === 'menunggu_konfirmasi')
                    <span class="badge badge-menunggu">⏳ Menunggu Konfirmasi</span>
                @else
                    <span class="badge badge-selesai">✅ Sudah Dikonfirmasi</span>
                @endif
            </div>
            <div class="info-row"><span>Status Pesanan</span>
                <span class="badge badge-{{ strtolower($pesanan->status) }}">{{ $pesanan->status }}</span>
            </div>
            @if($pesanan->catatan)
            <div class="info-row"><span>Catatan</span><span>{{ $pesanan->catatan }}</span></div>
            @endif
        </div>

        {{-- BUKTI TRANSFER --}}
        @if($pesanan->pembayaran === 'transfer')
        <div class="card-box" style="margin-bottom:20px;">
            <div class="card-title">🧾 Bukti Transfer</div>

            @if($pesanan->bukti_transfer)
                <div style="display:flex; gap:20px; align-items:flex-start; flex-wrap:wrap;">
                    <div>
                        <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                             style="width:200px; height:200px; object-fit:cover; border-radius:10px; border:1px solid #f9a8d4; cursor:pointer;"
                             onclick="openModal(this.src)">
                        <div style="font-size:11px; color:#999; text-align:center; margin-top:6px;">Klik untuk perbesar</div>
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:13px; font-weight:600; color:#831843; margin-bottom:8px;">Detail Transfer</div>
                        <div style="font-size:13px; color:#555; margin-bottom:4px;">
                            <span style="color:#999;">Bank:</span> <strong>{{ $pesanan->bank ?? '-' }}</strong>
                        </div>
                        <div style="font-size:13px; color:#555; margin-bottom:4px;">
                            <span style="color:#999;">Nominal:</span>
                            <strong style="color:#ec4899;">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
                        </div>
                        <div style="font-size:13px; color:#555; margin-bottom:16px;">
                            <span style="color:#999;">Status:</span>
                            @if($pesanan->status_bayar === 'sudah_bayar')
                                <strong style="color:#2e7d32;">✅ Sudah Dikonfirmasi</strong>
                            @else
                                <strong style="color:#e65100;">⏳ Menunggu Konfirmasi</strong>
                            @endif
                        </div>

                        @if($pesanan->status_bayar !== 'sudah_bayar')
                        <form method="POST" action="/admin/pesanan/{{ $pesanan->id }}/konfirmasi-bayar">
                            @csrf
                            <button type="submit"
                                style="padding:10px 20px; background:#ec4899; color:white; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; font-family:inherit; transition:0.2s;"
                                onmouseover="this.style.background='#db2777'"
                                onmouseout="this.style.background='#ec4899'"
                                onclick="return confirm('Konfirmasi bahwa pembayaran ini sudah diterima?')">
                                ✅ Konfirmasi Pembayaran Diterima
                            </button>
                        </form>
                        <div style="font-size:11px; color:#999; margin-top:8px;">
                            * Setelah dikonfirmasi, status pesanan otomatis berubah ke <strong>Diproses</strong>
                        </div>
                        @else
                        <div style="background:#e8f5e9; border:1px solid #a5d6a7; border-radius:8px; padding:10px 14px; font-size:12px; color:#2e7d32;">
                            <i class="fa fa-check-circle"></i> Pembayaran sudah dikonfirmasi. Uang telah masuk ke kas.
                        </div>
                        @endif
                    </div>
                </div>

            @else
                <div style="background:#fff8ec; border:1px solid #fcd34d; border-radius:8px; padding:14px; font-size:13px; color:#92400e;">
                    <i class="fa fa-exclamation-triangle" style="margin-right:6px;"></i>
                    Pelanggan belum mengupload bukti transfer. Tunggu hingga pelanggan mengirimkan bukti pembayaran.
                </div>
            @endif
        </div>
        @endif

        {{-- INFO PELANGGAN --}}
        <div class="card-box" style="margin-bottom:20px;">
            <div class="card-title">👤 Info Pelanggan</div>
            <div class="info-row"><span>Nama</span><span>{{ $pesanan->user->name ?? '-' }}</span></div>
            <div class="info-row"><span>Email</span><span>{{ $pesanan->user->email ?? '-' }}</span></div>
            <div class="info-row"><span>No. HP</span><span>{{ $pesanan->no_hp }}</span></div>
            <div class="info-row"><span>Alamat</span><span>{{ $pesanan->alamat_kirim }}</span></div>
        </div>

        {{-- PRODUK --}}
        <div class="card-box">
            <div class="card-title">🛍️ Produk Dipesan</div>
            @foreach($pesanan->details as $d)
            <div style="display:flex; align-items:center; gap:14px; padding:12px 0; border-bottom:1px solid #f9f9f9;">
                <div style="width:60px; height:60px; border-radius:8px; overflow:hidden; background:#fce4ec; flex-shrink:0;">
                    @if($d->produk && $d->produk->foto)
                        <img src="{{ asset('storage/' . $d->produk->foto) }}" style="width:100%;height:100%;object-fit:cover;">
                    @endif
                </div>
                <div style="flex:1;">
                    <div style="font-size:14px; font-weight:500;">{{ $d->produk->nama ?? '-' }}</div>
                    <div style="font-size:12px; color:#999;">{{ $d->qty }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</div>
                </div>
                <div style="font-size:14px; font-weight:600; color:#ec4899;">
                    Rp {{ number_format($d->qty * $d->harga, 0, ',', '.') }}
                </div>
            </div>
            @endforeach
            <div style="text-align:right; padding-top:14px; font-size:16px; font-weight:700; color:#831843;">
                Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- KANAN - UPDATE STATUS --}}
    <div>
        <div class="card-box">
            <div class="card-title">🔄 Update Status</div>
            <p style="font-size:12px; color:#999; margin-bottom:16px;">
                Status saat ini: <strong>{{ $pesanan->status }}</strong>
            </p>

            @if($pesanan->pembayaran === 'transfer' && $pesanan->status_bayar !== 'sudah_bayar')
            <div style="background:#fff8ec; border:1px solid #fcd34d; border-radius:8px; padding:10px 12px; font-size:12px; color:#92400e; margin-bottom:14px;">
                <i class="fa fa-lock" style="margin-right:4px;"></i>
                Status hanya bisa diubah ke <strong>Diproses/Dikirim/Selesai</strong> setelah pembayaran dikonfirmasi.
            </div>
            @endif

            <form method="POST" action="/admin/pesanan/status/{{ $pesanan->id }}">
                @csrf
                <div style="display:flex; flex-direction:column; gap:10px;">
                    @foreach(['Menunggu','Diproses','Dikirim','Selesai','Dibatalkan'] as $s)
                    @php
                        $isActive = strtolower($pesanan->status) == strtolower($s);
                        $isLocked = $pesanan->pembayaran === 'transfer'
                                    && $pesanan->status_bayar !== 'sudah_bayar'
                                    && in_array($s, ['Diproses','Dikirim','Selesai']);
                    @endphp
                    <button type="submit" name="status" value="{{ $s }}"
                        style="padding:10px 16px; border-radius:8px;
                        border:2px solid {{ $isActive ? '#ec4899' : '#f0f0f0' }};
                        background:{{ $isActive ? '#fdf2f8' : ($isLocked ? '#f9f9f9' : 'white') }};
                        color:{{ $isActive ? '#9d174d' : ($isLocked ? '#bbb' : '#374151') }};
                        font-size:13px; cursor:{{ $isActive || $isLocked ? 'not-allowed' : 'pointer' }};
                        text-align:left; transition:0.2s; font-family:inherit;"
                        {{ $isActive || $isLocked ? 'disabled' : '' }}>
                        @if($s == 'Menunggu') ⏳
                        @elseif($s == 'Diproses') ⚙️
                        @elseif($s == 'Dikirim') 🚚
                        @elseif($s == 'Selesai') ✅
                        @else ❌
                        @endif
                        {{ $s }}
                        @if($isActive) <span style="float:right; font-size:11px;">✓ Aktif</span>
                        @elseif($isLocked) <span style="float:right; font-size:10px;">🔒</span>
                        @endif
                    </button>
                    @endforeach
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Preview --}}
<div id="imgModal" onclick="closeModal()"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:999; align-items:center; justify-content:center;">
    <span onclick="closeModal()" style="position:absolute; top:20px; right:24px; color:white; font-size:30px; cursor:pointer;">&times;</span>
    <img id="modalImg" src="" style="max-width:90vw; max-height:90vh; border-radius:12px;">
</div>

<style>
.card-box {
    background: white; border-radius: 12px; padding: 20px;
    border: 1px solid #f0f0f0; box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.card-title {
    font-size: 15px; font-weight: 600; color: #1a1a1a;
    margin-bottom: 16px; padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}
.info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 8px 0; border-bottom: 1px solid #f9f9f9; font-size: 13px;
}
.info-row span:first-child { color: #999; }
.badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-menunggu  { background: #fef3c7; color: #92400e; }
.badge-diproses  { background: #dbeafe; color: #1e40af; }
.badge-dikirim   { background: #ede9fe; color: #5b21b6; }
.badge-selesai   { background: #d1fae5; color: #065f46; }
.badge-dibatalkan { background: #fee2e2; color: #991b1b; }
</style>

<script>
function openModal(src) {
    document.getElementById('modalImg').src = src;
    const modal = document.getElementById('imgModal');
    modal.style.display = 'flex';
}
function closeModal() {
    document.getElementById('imgModal').style.display = 'none';
}
</script>
@endsection