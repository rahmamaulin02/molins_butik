@extends('layout')

@section('content')
<div style="max-width:520px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/produk" style="color:#f4538a; font-size:13px; text-decoration:none;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin:0; font-size:20px; font-weight:600;">Edit Produk ✏️</h2>
    </div>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
        <form method="POST" action="/produk/update/{{ $data->id }}" enctype="multipart/form-data">
            @csrf

            {{-- Foto --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:8px;">Foto Produk</label>
                <div onclick="document.getElementById('fotoInput').click()"
                     style="cursor:pointer; width:100%; height:180px; border:2px dashed #f4538a; border-radius:12px; background:#fff5f8; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                    @if($data->foto)
                        <img id="preview" src="{{ asset('storage/' . $data->foto) }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        <img id="preview" style="display:none; width:100%; height:100%; object-fit:cover;">
                        <div id="placeholderText" style="text-align:center; color:#f4538a;">
                            <i class="fa fa-camera" style="font-size:24px; margin-bottom:8px;"></i>
                            <p style="font-size:12px; margin:0;">Ganti Foto</p>
                        </div>
                    @endif
                </div>
                <input type="file" id="fotoInput" name="foto" hidden accept="image/*" onchange="previewImage(this)">
            </div>

            {{-- Nama --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Nama Produk</label>
                <input type="text" name="nama" value="{{ $data->nama }}" required
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Kategori --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Kategori</label>
                <select name="kategori" style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px; background:white;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k }}" {{ $data->kategori == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Warna --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Warna
                    <span style="font-size:11px; color:#999; font-weight:400;">(pisahkan dengan koma, contoh: Hitam, Putih, Merah)</span>
                </label>
                <input type="text" name="warna" value="{{ $data->warna }}" placeholder="contoh: Hitam, Putih, Navy"
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Ukuran --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Ukuran
                    <span style="font-size:11px; color:#999; font-weight:400;">(pisahkan dengan koma, contoh: S, M, L, XL)</span>
                </label>
                <input type="text" name="ukuran" value="{{ $data->ukuran }}" placeholder="contoh: S, M, L, XL"
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Deskripsi --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Deskripsi Produk</label>
                <textarea name="deskripsi" rows="4" placeholder="Tulis deskripsi produk di sini..."
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px; resize:vertical;">{{ $data->deskripsi }}</textarea>
            </div>

            {{-- Harga --}}
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ $data->harga }}" required
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Stok --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:6px;">Stok</label>
                <input type="number" name="stok" value="{{ $data->stok }}" required
                    style="width:100%; padding:9px; border:1px solid #e0c8d0; border-radius:8px; font-family:'Poppins',sans-serif; font-size:13px;">
            </div>

            {{-- Tombol --}}
            <div style="display:flex; gap:10px;">
                <a href="/produk" style="flex:1; text-align:center; padding:9px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#555; font-size:13px;">Batal</a>
                <button type="submit" class="btn" style="flex:2; padding:9px;">Update Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').style.display = 'block';
            const placeholder = document.getElementById('placeholderText');
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection