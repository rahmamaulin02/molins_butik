@extends('layout')

@section('content')

{{-- TOPBAR --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
    <div>
        <h1 style="font-size:22px; font-weight:600; color:#831843; margin:0;">Dashboard Admin 🎀</h1>
        <p style="font-size:13px; color:#be185d; margin:4px 0 0;">Selamat datang, {{ Auth::user()->name }} 👑</p>
    </div>
    <div style="display:flex; align-items:center; gap:12px;">
        {{-- Notifikasi --}}
        <div style="position:relative;">
            <div style="width:36px;height:36px;border-radius:50%;background:white;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.1);cursor:pointer;font-size:16px;">
                🔔
            </div>
            @if(isset($stokHampirHabis) && $stokHampirHabis->count() > 0)
            <span style="position:absolute;top:-4px;right:-4px;background:#ec4899;color:white;font-size:10px;border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center;font-weight:600;">
                {{ $stokHampirHabis->count() }}
            </span>
            @endif
        </div>
        {{-- Avatar --}}
        <div style="display:flex;align-items:center;gap:8px;background:white;padding:6px 14px 6px 8px;border-radius:30px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
            <div style="width:32px;height:32px;border-radius:50%;background:#ec4899;color:white;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:13px;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size:13px;font-weight:600;color:#831843;">{{ Auth::user()->name }}</div>
                <div style="font-size:11px;color:#be185d;">Super Admin</div>
            </div>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px;">

    <div style="background:white;border-radius:14px;padding:16px 18px;border-left:4px solid #f472b6;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:12px;color:#9d174d;margin-bottom:6px;"><i class="fa fa-box"></i> Total Produk</div>
        <div style="font-size:28px;font-weight:600;color:#831843;">{{ $totalProduk ?? 0 }}</div>
        <div style="font-size:11px;color:#be185d;margin-top:4px;">item terdaftar</div>
    </div>

    <div style="background:white;border-radius:14px;padding:16px 18px;border-left:4px solid #a78bfa;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:12px;color:#9d174d;margin-bottom:6px;"><i class="fa fa-truck"></i> Total Supplier</div>
        <div style="font-size:28px;font-weight:600;color:#831843;">—</div>
        <div style="font-size:11px;color:#be185d;margin-top:4px;">supplier aktif</div>
    </div>

    <div style="background:white;border-radius:14px;padding:16px 18px;border-left:4px solid #34d399;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:12px;color:#9d174d;margin-bottom:6px;"><i class="fa fa-users"></i> Total Karyawan</div>
        <div style="font-size:28px;font-weight:600;color:#831843;">—</div>
        <div style="font-size:11px;color:#be185d;margin-top:4px;">karyawan aktif</div>
    </div>

    <div style="background:white;border-radius:14px;padding:16px 18px;border-left:4px solid #fbbf24;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:12px;color:#9d174d;margin-bottom:6px;"><i class="fa fa-warning"></i> Stok Habis</div>
        <div style="font-size:28px;font-weight:600;color:#831843;">{{ $stokHabis ?? 0 }}</div>
        <div style="font-size:11px;color:#be185d;margin-top:4px;">produk perlu restock</div>
    </div>

</div>

{{-- BARIS 2: NOTIF + QUICK MENU --}}
<div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:20px;">

    {{-- Notifikasi / Alert --}}
    <div style="background:white;border-radius:14px;padding:18px;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:14px;font-weight:600;color:#831843;margin-bottom:12px;"><i class="fa fa-bell"></i> Notifikasi</div>

        @if(isset($stokHabis) && $stokHabis > 0)
        <div style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;background:#fef2f2;color:#991b1b;font-size:13px;margin-bottom:8px;">
            <span style="width:8px;height:8px;border-radius:50%;background:#ef4444;flex-shrink:0;display:inline-block;"></span>
            {{ $stokHabis }} produk stoknya habis
        </div>
        @endif

        @if(isset($stokHampirHabis) && $stokHampirHabis->count() > 0)
        @foreach($stokHampirHabis as $p)
        <div style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;background:#fff7ed;color:#92400e;font-size:13px;margin-bottom:8px;">
            <span style="width:8px;height:8px;border-radius:50%;background:#f59e0b;flex-shrink:0;display:inline-block;"></span>
            Stok <strong>{{ $p->nama }}</strong> hampir habis (sisa {{ $p->stok }})
        </div>
        @endforeach
        @endif

        @if((!isset($stokHabis) || $stokHabis == 0) && (!isset($stokHampirHabis) || $stokHampirHabis->count() == 0))
        <div style="font-size:13px;color:#be185d;text-align:center;padding:20px 0;">
            <i class="fa fa-check-circle" style="color:#34d399;font-size:20px;"></i><br>
            Semua stok aman!
        </div>
        @endif
    </div>

    {{-- Quick Menu --}}
    <div style="background:white;border-radius:14px;padding:18px;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
        <div style="font-size:14px;font-weight:600;color:#831843;margin-bottom:12px;"><i class="fa fa-grid"></i> Menu Cepat</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <a href="/produk" style="background:#fce7f3;border-radius:10px;padding:14px;text-align:center;text-decoration:none;color:#831843;transition:0.3s;" onmouseover="this.style.background='#fbcfe8'" onmouseout="this.style.background='#fce7f3'">
                <div style="font-size:22px;margin-bottom:4px;">📦</div>
                <div style="font-size:13px;font-weight:500;">Produk</div>
            </a>
            <a href="/supplier" style="background:#f5f3ff;border-radius:10px;padding:14px;text-align:center;text-decoration:none;color:#5b21b6;transition:0.3s;" onmouseover="this.style.background='#ede9fe'" onmouseout="this.style.background='#f5f3ff'">
                <div style="font-size:22px;margin-bottom:4px;">🚚</div>
                <div style="font-size:13px;font-weight:500;">Supplier</div>
            </a>
            <a href="/karyawan" style="background:#ecfdf5;border-radius:10px;padding:14px;text-align:center;text-decoration:none;color:#065f46;transition:0.3s;" onmouseover="this.style.background='#d1fae5'" onmouseout="this.style.background='#ecfdf5'">
                <div style="font-size:22px;margin-bottom:4px;">👥</div>
                <div style="font-size:13px;font-weight:500;">Karyawan</div>
            </a>
            <a href="/pengaturan" style="background:#fffbeb;border-radius:10px;padding:14px;text-align:center;text-decoration:none;color:#92400e;transition:0.3s;" onmouseover="this.style.background='#fef3c7'" onmouseout="this.style.background='#fffbeb'">
                <div style="font-size:22px;margin-bottom:4px;">⚙️</div>
                <div style="font-size:13px;font-weight:500;">Pengaturan</div>
            </a>
        </div>
    </div>

</div>

{{-- TABEL PRODUK TERBARU --}}
<div style="background:white;border-radius:14px;padding:18px;box-shadow:0 4px 12px rgba(0,0,0,0.06);">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <div style="font-size:14px;font-weight:600;color:#831843;"><i class="fa fa-clock"></i> Produk Terbaru</div>
        <a href="/produk" style="font-size:12px;color:#ec4899;text-decoration:none;">Lihat semua →</a>
    </div>

    @if(isset($produkTerbaru) && $produkTerbaru->count() > 0)
    <table style="margin-top:0;">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produkTerbaru as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->stok }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td>
                    @if($p->stok == 0)
                        <span style="background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:20px;font-size:11px;">Habis</span>
                    @elseif($p->stok <= 5)
                        <span style="background:#fef9c3;color:#854d0e;padding:3px 10px;border-radius:20px;font-size:11px;">Hampir habis</span>
                    @else
                        <span style="background:#dcfce7;color:#166534;padding:3px 10px;border-radius:20px;font-size:11px;">Aktif</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align:center;padding:30px;color:#be185d;font-size:13px;">
        <i class="fa fa-box-open" style="font-size:30px;margin-bottom:8px;display:block;"></i>
        Belum ada produk. <a href="/produk/create" style="color:#ec4899;">Tambah sekarang →</a>
    </div>
    @endif
</div>

@endsection