@extends('layout')

@section('content')

<div style="max-width:560px;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:24px;">
        <a href="/produk" style="color:#f4538a; font-size:13px; text-decoration:none;">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h2 style="margin:0; font-size:20px; font-weight:600;">Detail Produk</h2>
    </div>

    <div style="background:white; border-radius:12px; padding:24px; border:1px solid #f5dde6;">

        {{-- Foto --}}
        <div style="text-align:center; margin-bottom:20px;">
            @if($data->foto)
                <img src="{{ asset('storage/' . $data->foto) }}"
                    style="width:180px; height:180px; object-fit:cover; border-radius:12px; border:1px solid #f5dde6;">
            @else
                <div style="width:180px; height:180px; border-radius:12px; background:#fce4ec; display:flex; align-items:center; justify-content:center; margin:0 auto;">
                    <i class="fa fa-tshirt" style="font-size:48px; color:#f4538a;"></i>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <table style="width:100%; font-size:13px; border-collapse:collapse;">
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999; width:140px;">SKU</td>
                <td style="padding:10px 0; font-weight:500;">SKU-{{ str_pad($data->id, 3, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999;">Nama Produk</td>
                <td style="padding:10px 0; font-weight:500;">{{ $data->nama }}</td>
            </tr>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999;">Kategori</td>
                <td style="padding:10px 0;">
                    @php
                        $katStyle = match($data->kategori) {
                            'Dress'  => 'background:#fce4ec; color:#c2185b;',
                            'Blouse' => 'background:#e3f2fd; color:#1565c0;',
                            'Celana' => 'background:#fff3e0; color:#e65100;',
                            'Rok'    => 'background:#f3e5f5; color:#6a1b9a;',
                            default  => 'background:#f5f5f5; color:#555;',
                        };
                    @endphp
                    <span style="padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500; {{ $katStyle }}">
                        {{ $data->kategori ?? 'Lainnya' }}
                    </span>
                </td>
            </tr>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999;">Ukuran</td>
                <td style="padding:10px 0;">
                    @if($data->ukuran)
                        <div style="display:flex; gap:4px; flex-wrap:wrap;">
                            @foreach(explode(',', $data->ukuran) as $uk)
                            <span style="background:#f5f5f5; color:#444; padding:2px 8px; border-radius:4px; font-size:12px; border:1px solid #eee;">
                                {{ trim($uk) }}
                            </span>
                            @endforeach
                        </div>
                    @else
                        <span style="color:#ccc;">—</span>
                    @endif
                </td>
            </tr>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999;">Harga</td>
                <td style="padding:10px 0;">
                    @if($data->harga_diskon)
                        <span style="color:#f4538a; font-weight:600;">Rp {{ number_format($data->harga_diskon, 0, ',', '.') }}</span>
                        <span style="color:#bbb; font-size:12px; text-decoration:line-through; margin-left:6px;">Rp {{ number_format($data->harga, 0, ',', '.') }}</span>
                    @else
                        <span style="color:#f4538a; font-weight:600;">Rp {{ number_format($data->harga, 0, ',', '.') }}</span>
                    @endif
                </td>
            </tr>
            <tr style="border-bottom:1px solid #f5f5f5;">
                <td style="padding:10px 0; color:#999;">Stok</td>
                <td style="padding:10px 0; font-weight:500;">{{ $data->stok }}</td>
            </tr>
            <tr>
                <td style="padding:10px 0; color:#999;">Status</td>
                <td style="padding:10px 0;">
                    @if($data->stok == 0)
                        <span style="background:#feecec; color:#c62828; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">Habis</span>
                    @elseif($data->stok <= 5)
                        <span style="background:#fff3e0; color:#e65100; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">Stok Rendah</span>
                    @else
                        <span style="background:#e8f5e9; color:#2e7d32; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">Aktif</span>
                    @endif
                </td>
            </tr>
        </table>

        <div style="display:flex; gap:10px; margin-top:24px;">
            <a href="/produk" style="flex:1; text-align:center; padding:9px; border:1px solid #ddd; border-radius:8px; font-size:13px; color:#555; text-decoration:none;">
                Kembali
            </a>
            <a href="/produk/edit/{{ $data->id }}" class="btn" style="flex:2; text-align:center; padding:9px;">
                <i class="fa fa-edit"></i> Edit Produk
            </a>
        </div>
    </div>
</div>

@endsection