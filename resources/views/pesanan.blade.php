@extends('layout')

@section('content')
<div class="page-header-admin">
    <h1>📦 Manajemen Pesanan</h1>
    <p>Kelola dan konfirmasi pesanan masuk</p>
</div>

@if(session('success'))
    <div class="alert-success">✓ {{ session('success') }}</div>
@endif

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-num">{{ $totalPesanan }}</div>
        <div class="stat-label">Total Pesanan</div>
    </div>
    <div class="stat-card menunggu">
        <div class="stat-num">{{ $totalMenunggu }}</div>
        <div class="stat-label">Menunggu</div>
    </div>
    <div class="stat-card diproses">
        <div class="stat-num">{{ $totalDiproses }}</div>
        <div class="stat-label">Diproses</div>
    </div>
    <div class="stat-card dikirim">
        <div class="stat-num">{{ $totalDikirim }}</div>
        <div class="stat-label">Dikirim</div>
    </div>
    <div class="stat-card selesai">
        <div class="stat-num">{{ $totalSelesai }}</div>
        <div class="stat-label">Selesai</div>
    </div>
</div>

{{-- FILTER & SEARCH --}}
<div class="filter-bar">
    <form method="GET" action="/admin/pesanan" class="filter-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama pelanggan..." class="search-box">
        <select name="status" class="select-box" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['Menunggu','Diproses','Dikirim','Selesai','Dibatalkan'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-search">Cari</button>
        @if(request('search') || request('status'))
            <a href="/admin/pesanan" class="btn-reset">Reset</a>
        @endif
    </form>
</div>

{{-- TABEL PESANAN --}}
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $p)
            <tr>
                <td><strong>{{ $p->kode_pesanan }}</strong></td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td>{{ $p->pembayaran }}</td>
                <td>
                    <span class="badge badge-{{ strtolower($p->status) }}">{{ $p->status }}</span>
                </td>
                <td>{{ $p->created_at->format('d M Y, H:i') }}</td>
                <td>
                    <a href="/admin/pesanan/{{ $p->id }}" class="btn-detail">Lihat →</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:40px; color:#999;">
                    Tidak ada pesanan ditemukan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:16px;">{{ $pesanan->links() }}</div>
</div>

<style>
.page-header-admin { margin-bottom: 24px; }
.page-header-admin h1 { font-size: 22px; font-weight: 600; color: #1a1a1a; }
.page-header-admin p { font-size: 13px; color: #999; margin-top: 4px; }

.alert-success {
    background: #d1fae5; color: #065f46; padding: 12px 16px;
    border-radius: 8px; margin-bottom: 20px; font-size: 13px;
}

.stats-grid {
    display: grid; grid-template-columns: repeat(5, 1fr);
    gap: 14px; margin-bottom: 24px;
}
.stat-card {
    background: white; border-radius: 12px; padding: 20px;
    text-align: center; border: 1px solid #f0f0f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.stat-card.menunggu { border-top: 3px solid #f59e0b; }
.stat-card.diproses { border-top: 3px solid #3b82f6; }
.stat-card.dikirim  { border-top: 3px solid #8b5cf6; }
.stat-card.selesai  { border-top: 3px solid #10b981; }
.stat-num { font-size: 28px; font-weight: 700; color: #1a1a1a; }
.stat-label { font-size: 12px; color: #999; margin-top: 4px; }

.filter-bar { margin-bottom: 20px; }
.filter-form { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.search-box {
    padding: 9px 16px; border: 1px solid #e5e7eb; border-radius: 8px;
    font-size: 13px; outline: none; min-width: 260px;
}
.select-box {
    padding: 9px 16px; border: 1px solid #e5e7eb; border-radius: 8px;
    font-size: 13px; outline: none; background: white; cursor: pointer;
}
.btn-search {
    padding: 9px 20px; background: #ec4899; color: white;
    border: none; border-radius: 8px; font-size: 13px; cursor: pointer;
}
.btn-reset {
    padding: 9px 20px; background: #f3f4f6; color: #374151;
    border-radius: 8px; font-size: 13px; text-decoration: none;
}

.table-wrap {
    background: white; border-radius: 12px;
    border: 1px solid #f0f0f0; overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.table { width: 100%; border-collapse: collapse; }
.table thead { background: #fdf2f8; }
.table th {
    padding: 14px 16px; text-align: left;
    font-size: 12px; color: #9d174d;
    font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;
}
.table td {
    padding: 14px 16px; font-size: 13px;
    color: #374151; border-top: 1px solid #f9f9f9;
}
.table tbody tr:hover { background: #fdf2f8; }

.badge {
    display: inline-block; padding: 4px 12px;
    border-radius: 20px; font-size: 11px; font-weight: 600;
}
.badge-menunggu  { background: #fef3c7; color: #92400e; }
.badge-diproses  { background: #dbeafe; color: #1e40af; }
.badge-dikirim   { background: #ede9fe; color: #5b21b6; }
.badge-selesai   { background: #d1fae5; color: #065f46; }
.badge-dibatalkan { background: #fee2e2; color: #991b1b; }

.btn-detail {
    display: inline-block; padding: 6px 14px;
    background: #fdf2f8; color: #9d174d;
    border-radius: 6px; font-size: 12px;
    text-decoration: none; transition: 0.2s;
}
.btn-detail:hover { background: #ec4899; color: white; }
</style>
@endsection