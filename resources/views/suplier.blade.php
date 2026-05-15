@extends('layout')

@section('content')
<div style="max-width: 900px;">
    {{-- Header dengan Tombol Tambah --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 style="margin:0; font-size:20px; font-weight:600;">Data Supplier 🏢</h2>
        <a href="/supplier/create" class="btn" style="padding: 10px 20px;">+ Tambah Supplier</a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:white; padding:20px; border-radius:12px; border:1px solid #f5dde6;">
        <div style="margin-bottom:15px;">
            <form method="GET" action="/supplier" style="display:flex; gap:8px;">
                <input type="text" name="search" placeholder="Cari supplier..." 
                    style="padding:8px 12px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; width:250px;">
                <button class="btn">Cari</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $s)
                <tr>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>{{ $s->no_hp }}</td>
                    <td style="text-align:center;">
                        <a href="/supplier/{{ $s->id }}/edit" class="btn" style="background:#ffc107; color:black; padding:5px 10px; font-size:11px;">
                            <i class="fa fa-edit"></i>
                        </a>
                        <form action="/supplier/{{ $s->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn" style="background:#dc3545; padding:5px 10px; font-size:11px;" onclick="return confirm('Hapus supplier?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection