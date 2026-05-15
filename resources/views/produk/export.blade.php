@extends('layout')

@section('content')
<div style="max-width:520px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/produk" style="color:#f4538a; font-size:13px; text-decoration:none;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin:0; font-size:20px; font-weight:600;">Export Data Produk 📊</h2>
    </div>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">
        <p style="font-size:14px; color:#666; margin-bottom:20px;">Pilih kriteria data yang ingin Anda ekspor ke dalam file Excel/CSV.</p>
        
        <form method="POST" action="/produk/export/download">
            @csrf

            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:500; margin-bottom:8px; color:#333;">Status Stok Produk</label>
                <select name="status" style="width:100%; padding:10px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; background:white;">
                    <option value="semua">Semua Produk</option>
                    <option value="aktif">Produk Aktif (Stok > 5)</option>
                    <option value="rendah">Stok Rendah (1 - 5)</option>
                    <option value="habis">Stok Habis (0)</option>
                </select>
            </div>

            <div style="display:flex; gap:10px;">
                <a href="/produk" style="flex:1; text-align:center; padding:10px; border:1px solid #ddd; border-radius:8px; font-size:13px; color:#555; text-decoration:none;">
                    Batal
                </a>
                <button type="submit" class="btn" style="flex:2; padding:10px; font-family:'Poppins',sans-serif; cursor:pointer;">
                    <i class="fa fa-download"></i> Download Excel
                </button>
            </div>
        </form>

        <div style="margin-top:20px; padding:12px; background:#fff5f8; border-radius:8px; border:1px dashed #f4538a;">
            <small style="color:#f4538a; font-size:11px;">
                <i class="fa fa-info-circle"></i> File akan diunduh dalam format .csv yang dapat dibuka langsung menggunakan Microsoft Excel atau Google Sheets.
            </small>
        </div>
    </div>
</div>
@endsection