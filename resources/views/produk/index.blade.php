@extends('layout')

@section('content')

{{-- Header --}}
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <h2 style="margin:0; font-size:22px; font-weight:600; color:#831843;">Data Produk 🛍️</h2>
    <div style="display:flex; gap:8px;">
        <a href="/produk/export" style="background:white; color:#555; border:1px solid #ddd; padding:8px 14px; border-radius:8px; text-decoration:none; font-size:13px;">
            <i class="fa fa-file-excel"></i> Export Excel
        </a>
        <a href="/produk/create" class="btn">+ Tambah Produk</a>
    </div>
</div>

{{-- Stat Cards --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:18px;">
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Produk</div>
        <div style="font-size:20px; font-weight:600;">{{ $totalProduk }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Stok</div>
        <div style="font-size:20px; font-weight:600;">{{ $totalStok }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Stok Rendah</div>
        <div style="font-size:20px; font-weight:600; color:#e24b4a;">{{ $stokRendah }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Nilai</div>
        <div style="font-size:16px; font-weight:600; color:#f4538a;">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="/produk" style="display:flex; gap:8px; margin-bottom:14px; flex-wrap:wrap; align-items:center;">
    <div style="position:relative; flex:1; min-width:180px; max-width:240px;">
        <i class="fa fa-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#bbb; font-size:12px;"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
            style="width:100%; padding:8px 12px 8px 30px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
    </div>
    <select name="kategori" style="border:1px solid #e0c8d0; border-radius:8px; padding:8px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
        <option value="">Semua Kategori</option>
        @foreach($kategoris as $k)
            <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>
        @endforeach
    </select>
    <select name="status" style="border:1px solid #e0c8d0; border-radius:8px; padding:8px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
        <option value="">Semua Status</option>
        <option value="aktif"  {{ request('status')=='aktif'  ? 'selected' : '' }}>Aktif</option>
        <option value="rendah" {{ request('status')=='rendah' ? 'selected' : '' }}>Stok Rendah</option>
        <option value="habis"  {{ request('status')=='habis'  ? 'selected' : '' }}>Habis</option>
    </select>
    <select name="sort" style="border:1px solid #e0c8d0; border-radius:8px; padding:8px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
        <option value="terbaru"   {{ request('sort')=='terbaru'   ? 'selected' : '' }}>Terbaru</option>
        <option value="harga_desc"{{ request('sort')=='harga_desc'? 'selected' : '' }}>Harga Tertinggi</option>
        <option value="stok_asc"  {{ request('sort')=='stok_asc'  ? 'selected' : '' }}>Stok Terendah</option>
    </select>
    <button type="submit" class="btn" style="padding:8px 16px;">Filter</button>
    <a href="/produk" style="padding:8px 14px; border-radius:8px; border:1px solid #ec4899; color:#ec4899; font-size:13px; text-decoration:none;">Reset</a>
</form>

{{-- Notifikasi --}}
@if(session('success'))
<div style="background:#e8f5e9; color:#2e7d32; padding:10px 16px; border-radius:8px; margin-bottom:14px; font-size:13px; border:1px solid #c8e6c9;">
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

{{-- Tabel --}}
<div style="background:white; border-radius:12px; border:1px solid #f5dde6; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#fce4ec;">
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Produk</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Kategori</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Harga</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Stok</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Status</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Tgl Ditambah</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            <tr style="border-top:1px solid #fce4ec;" onmouseover="this.style.background='#fff5f8'" onmouseout="this.style.background='white'">

                {{-- Foto + Nama --}}
                <td style="padding:11px 14px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:44px; height:44px; border-radius:8px; overflow:hidden; background:#fce4ec; flex-shrink:0; border:1px solid #f5dde6; display:flex; align-items:center; justify-content:center;">
                            @if($d->foto)
                                <img src="{{ asset('storage/' . $d->foto) }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <i class="fa fa-image" style="color:#f4538a; font-size:16px;"></i>
                            @endif
                        </div>
                        <div>
                            <div style="font-weight:500; color:#1a1a1a;">{{ $d->nama }}</div>
                            <div style="font-size:11px; color:#bbb;">SKU-{{ str_pad($d->id, 3, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </td>

                {{-- Kategori --}}
                <td style="padding:11px 14px;">
                    @if($d->kategori)
                        @php
                            $warna = [
                                'Dress'      => 'background:#fce7f3;color:#9d174d;',
                                'Atasan'     => 'background:#f0fdf4;color:#166534;',
                                'Bawahan'    => 'background:#eff6ff;color:#1e40af;',
                                'Outer'      => 'background:#fef9c3;color:#854d0e;',
                                'Aksesoris'  => 'background:#f5f3ff;color:#5b21b6;',
                            ];
                            $style = $warna[$d->kategori] ?? 'background:#f3f4f6;color:#374151;';
                        @endphp
                        <span style="{{ $style }} padding:3px 10px; border-radius:20px; font-size:11px;">{{ $d->kategori }}</span>
                    @else
                        <span style="color:#bbb; font-size:11px;">—</span>
                    @endif
                </td>

                {{-- Harga --}}
                <td style="padding:11px 14px; color:#f4538a; font-weight:600;">
                    Rp {{ number_format($d->harga, 0, ',', '.') }}
                </td>

                {{-- Stok --}}
                <td style="padding:11px 14px;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span>{{ $d->stok }}</span>
                        @php
                            $persen = $d->stok > 0 ? min(100, ($d->stok / 50) * 100) : 0;
                            $warnaBar = $d->stok == 0 ? '#ef4444' : ($d->stok <= 5 ? '#f59e0b' : '#34d399');
                        @endphp
                        <div style="width:40px; height:5px; border-radius:3px; background:#fce4ec; overflow:hidden;">
                            <div style="width:{{ $persen }}%; height:100%; background:{{ $warnaBar }}; border-radius:3px;"></div>
                        </div>
                    </div>
                </td>

                {{-- Status --}}
                <td style="padding:11px 14px;">
                    @if($d->stok == 0)
                        <span style="background:#feecec; color:#c62828; padding:3px 10px; border-radius:20px; font-size:11px;">Habis</span>
                    @elseif($d->stok <= 5)
                        <span style="background:#fff3e0; color:#e65100; padding:3px 10px; border-radius:20px; font-size:11px;">Stok Rendah</span>
                    @else
                        <span style="background:#e8f5e9; color:#2e7d32; padding:3px 10px; border-radius:20px; font-size:11px;">Aktif</span>
                    @endif
                </td>

                {{-- Tanggal --}}
                <td style="padding:11px 14px; color:#999; font-size:11px;">
                    {{ $d->created_at->format('d M Y') }}
                </td>

                {{-- Aksi --}}
                <td style="padding:11px 14px;">
                    <a href="/produk/edit/{{ $d->id }}" style="color:#1565c0; text-decoration:underline; font-size:12px;">Edit</a>
                    <span style="color:#ddd; margin:0 4px;">|</span>
                    <a href="/produk/delete/{{ $d->id }}" onclick="return confirm('Hapus produk ini?')" style="color:#e24b4a; text-decoration:underline; font-size:12px;">Hapus</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:30px; text-align:center; color:#bbb; font-size:13px;">
                    <i class="fa fa-box-open" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                    Belum ada produk. <a href="/produk/create" style="color:#ec4899;">Tambah sekarang →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div style="padding:12px 14px; border-top:1px solid #fce4ec; display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:12px; color:#999;">Menampilkan {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} produk</span>
        {{ $data->links() }}
    </div>
</div>

@endsection