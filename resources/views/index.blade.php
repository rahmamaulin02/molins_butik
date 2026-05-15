@extends('layout')

@section('content')

<div class="title">Data Produk 🎀</div>

<a href="/produk/create" class="btn" style="margin-bottom:15px; display:inline-block;">
    + Tambah Produk
</a>

<table>
    <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr>
        <td>{{ $d->nama }}</td>
        <td>Rp {{ number_format($d->harga) }}</td>
        <td>{{ $d->stok }}</td>
        <td>
            <a href="/produk/edit/{{ $d->id }}" class="btn" style="background:#4CAF50;">
                Edit
            </a>

            <a href="/produk/delete/{{ $d->id }}" class="btn" style="background:#e74c3c;">
                Hapus
            </a>
        </td>
    </tr>
    @endforeach

</table>

@endsection