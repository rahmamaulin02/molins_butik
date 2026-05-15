@extends('layout')

@section('content')
<div style="max-width:520px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/supplier" style="color:#f4538a; font-size:13px; text-decoration:none;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin:0; font-size:20px; font-weight:600;">Tambah Supplier Baru 🚚</h2>
    </div>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
        <form method="POST" action="/supplier/store">
            @csrf

            {{-- Nama Supplier --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Nama Supplier</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama supplier" required
                    style="width:100%; padding:10px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Alamat --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Alamat</label>
                <textarea name="alamat" rows="3" placeholder="Alamat lengkap supplier" required
                    style="width:100%; padding:10px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px; resize: none;">{{ old('alamat') }}</textarea>
            </div>

            {{-- No HP --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">No HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 0812..." required
                    style="width:100%; padding:10px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Tombol --}}
            <div style="display:flex; gap:10px;">
                <a href="/supplier" style="flex:1; text-align:center; padding:10px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#555; font-size:13px;">Batal</a>
                <button type="submit" class="btn" style="flex:2; padding:10px; font-weight: 600;">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>
@endsection