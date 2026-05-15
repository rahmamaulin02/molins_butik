@extends('layout')

@section('content')

<div style="max-width:680px;">

{{-- Header --}}
<div style="margin-bottom:24px;">
    <h2 style="margin:0; font-size:22px; font-weight:600; color:#831843;">Pengaturan ⚙️</h2>
    <p style="font-size:13px; color:#be185d; margin:4px 0 0;">Kelola profil, password, dan informasi toko</p>
</div>

{{-- Notifikasi --}}
@if(session('success'))
<div style="background:#e8f5e9; color:#2e7d32; padding:10px 16px; border-radius:8px; margin-bottom:16px; font-size:13px; border:1px solid #c8e6c9;">
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error_password'))
<div style="background:#feecec; color:#c62828; padding:10px 16px; border-radius:8px; margin-bottom:16px; font-size:13px; border:1px solid #ffcdd2;">
    <i class="fa fa-times-circle"></i> {{ session('error_password') }}
</div>
@endif

{{-- TAB NAVIGATION --}}
@php $tab = request('tab', 'profil'); @endphp
<div style="display:flex; gap:4px; margin-bottom:20px; background:white; padding:5px; border-radius:10px; border:1px solid #f5dde6; width:fit-content;">
    <a href="/pengaturan?tab=profil"
        style="padding:8px 18px; border-radius:7px; font-size:13px; text-decoration:none; font-weight:500;
        {{ $tab=='profil' ? 'background:#ec4899; color:white;' : 'color:#9d174d;' }}">
        <i class="fa fa-user"></i> Profil
    </a>
    <a href="/pengaturan?tab=password"
        style="padding:8px 18px; border-radius:7px; font-size:13px; text-decoration:none; font-weight:500;
        {{ $tab=='password' ? 'background:#ec4899; color:white;' : 'color:#9d174d;' }}">
        <i class="fa fa-lock"></i> Password
    </a>
    <a href="/pengaturan?tab=toko"
        style="padding:8px 18px; border-radius:7px; font-size:13px; text-decoration:none; font-weight:500;
        {{ $tab=='toko' ? 'background:#ec4899; color:white;' : 'color:#9d174d;' }}">
        <i class="fa fa-store"></i> Toko
    </a>
    <a href="/pengaturan?tab=kategori"
        style="padding:8px 18px; border-radius:7px; font-size:13px; text-decoration:none; font-weight:500;
        {{ $tab=='kategori' ? 'background:#ec4899; color:white;' : 'color:#9d174d;' }}">
        <i class="fa fa-tags"></i> Kategori
    </a>
</div>

{{-- ======================== TAB PROFIL ======================== --}}
@if($tab == 'profil')
<div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">

    {{-- Avatar --}}
    <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid #fce4ec;">
        <div style="width:70px; height:70px; border-radius:50%; overflow:hidden; background:#fce4ec; border:2px solid #f9a8d4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            @if(Auth::user()->foto ?? null)
                <img src="{{ asset('storage/' . Auth::user()->foto) }}" style="width:100%; height:100%; object-fit:cover;">
            @else
                <span style="font-size:26px; font-weight:600; color:#ec4899;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</span>
            @endif
        </div>
        <div>
            <div style="font-size:16px; font-weight:600; color:#831843;">{{ Auth::user()->name }}</div>
            <div style="font-size:13px; color:#be185d;">{{ Auth::user()->email }}</div>
            <div style="font-size:11px; color:#bbb; margin-top:2px;">Super Admin</div>
        </div>
    </div>

    <form method="POST" action="/pengaturan/profil" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Nama Lengkap</label>
            <input type="text" name="name" value="{{ Auth::user()->name }}" required
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Email</label>
            <input type="email" name="email" value="{{ Auth::user()->email }}" required
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Foto Profil</label>
            <input type="file" name="foto" accept="image/*"
                style="font-size:13px; font-family:'Poppins',sans-serif;">
            <div style="font-size:11px; color:#bbb; margin-top:4px;">Format: JPG, PNG. Maks 2MB.</div>
        </div>
        <button type="submit" class="btn" style="padding:9px 24px;">
            <i class="fa fa-save"></i> Simpan Perubahan
        </button>
    </form>
</div>
@endif

{{-- ======================== TAB PASSWORD ======================== --}}
@if($tab == 'password')
<div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
    <div style="margin-bottom:18px;">
        <div style="font-size:14px; font-weight:600; color:#831843; margin-bottom:4px;"><i class="fa fa-shield-alt"></i> Ubah Password</div>
        <div style="font-size:12px; color:#be185d;">Pastikan password baru minimal 6 karakter</div>
    </div>
    <form method="POST" action="/pengaturan/password">
        @csrf
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Password Lama</label>
            <input type="password" name="password_lama" required
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Password Baru</label>
            <input type="password" name="password_baru" required
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Konfirmasi Password Baru</label>
            <input type="password" name="password_baru_confirmation" required
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
        </div>
        <button type="submit" class="btn" style="padding:9px 24px;">
            <i class="fa fa-key"></i> Ubah Password
        </button>
    </form>
</div>
@endif

{{-- ======================== TAB TOKO ======================== --}}
@if($tab == 'toko')
<div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
    <div style="margin-bottom:18px;">
        <div style="font-size:14px; font-weight:600; color:#831843; margin-bottom:4px;"><i class="fa fa-store"></i> Informasi Toko</div>
        <div style="font-size:12px; color:#be185d;">Informasi ini ditampilkan di seluruh halaman admin</div>
    </div>

    {{-- Logo toko --}}
    @if($toko && $toko->logo)
    <div style="margin-bottom:16px;">
        <div style="font-size:12px; color:#831843; font-weight:500; margin-bottom:6px;">Logo Saat Ini</div>
        <img src="{{ asset('storage/' . $toko->logo) }}" style="height:60px; border-radius:8px; border:1px solid #f5dde6;">
    </div>
    @endif

    <form method="POST" action="/pengaturan/toko" enctype="multipart/form-data">
        @csrf
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Nama Toko</label>
                <input type="text" name="nama_toko" value="{{ $toko->nama_toko ?? 'Molins Butik' }}" required
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">No. HP Toko</label>
                <input type="text" name="no_hp" value="{{ $toko->no_hp ?? '' }}"
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Email Toko</label>
                <input type="email" name="email_toko" value="{{ $toko->email_toko ?? '' }}"
                    style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Instagram</label>
                <div style="display:flex; align-items:center; border:1px solid #e0c8d0; border-radius:8px; overflow:hidden;">
                    <span style="padding:9px 10px; background:#fce7f3; color:#be185d; font-size:13px;">@</span>
                    <input type="text" name="instagram" value="{{ $toko->instagram ?? '' }}"
                        style="flex:1; padding:9px 12px; border:none; font-size:13px; font-family:'Poppins',sans-serif; outline:none;">
                </div>
            </div>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Alamat Toko</label>
            <textarea name="alamat" rows="2"
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; resize:vertical;">{{ $toko->alamat ?? '' }}</textarea>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Deskripsi Toko</label>
            <textarea name="deskripsi" rows="3"
                style="width:100%; padding:9px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; resize:vertical;">{{ $toko->deskripsi ?? '' }}</textarea>
        </div>
        <div style="margin-bottom:20px;">
            <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px; color:#831843;">Logo Toko</label>
            <input type="file" name="logo" accept="image/*"
                style="font-size:13px; font-family:'Poppins',sans-serif;">
            <div style="font-size:11px; color:#bbb; margin-top:4px;">Format: JPG, PNG. Maks 2MB.</div>
        </div>
        <button type="submit" class="btn" style="padding:9px 24px;">
            <i class="fa fa-save"></i> Simpan Informasi Toko
        </button>
    </form>
</div>
@endif

{{-- ======================== TAB KATEGORI ======================== --}}
@if($tab == 'kategori')
<div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
    <div style="margin-bottom:18px;">
        <div style="font-size:14px; font-weight:600; color:#831843; margin-bottom:4px;"><i class="fa fa-tags"></i> Kategori Produk</div>
        <div style="font-size:12px; color:#be185d;">Kategori ini digunakan saat menambah atau mengedit produk</div>
    </div>

    @php
        $kategoris = ['Dress', 'Atasan', 'Bawahan', 'Outer', 'Aksesoris'];
    @endphp

    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px;">
        @foreach($kategoris as $k)
        <div style="display:flex; align-items:center; gap:6px; background:#fce7f3; border:1px solid #f9a8d4; border-radius:20px; padding:5px 12px;">
            <span style="font-size:13px; color:#9d174d;">{{ $k }}</span>
            <span style="font-size:11px; color:#bbb; cursor:default;">✕</span>
        </div>
        @endforeach
    </div>

    <div style="background:#fff5f8; border:1px dashed #f9a8d4; border-radius:10px; padding:14px; font-size:13px; color:#be185d;">
        <i class="fa fa-info-circle"></i>
        Untuk menambah atau menghapus kategori, silakan hubungi developer atau edit langsung di file <code>ProdukController.php</code> pada bagian variabel <code>$kategoris</code>.
    </div>
</div>
@endif

</div>
@endsection