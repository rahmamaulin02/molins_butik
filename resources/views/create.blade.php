@extends('layout')

@section('content')

<div style="max-width:520px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/produk" style="color:#f4538a; font-size:13px; text-decoration:none;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin:0; font-size:20px; font-weight:600;">Tambah Produk 🛍️</h2>
    </div>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
        @if($errors->any())
        <div style="background:#feecec; color:#c62828; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:13px;">
            <ul style="margin:0; padding-left:16px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="/produk/store">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#333;">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Dress Batik"
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#333;">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 150000"
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#333;">Stok</label>
                <input type="number" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 10"
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>

            <div style="display:flex; gap:10px;">
                <a href="/produk" style="flex:1; text-align:center; padding:9px; border:1px solid #ddd; border-radius:8px; font-size:13px; color:#555; text-decoration:none;">
                    Batal
                </a>
                <button type="submit" class="btn" style="flex:2; padding:9px; font-family:'Poppins',sans-serif;">
                    <i class="fa fa-save"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

@endsection