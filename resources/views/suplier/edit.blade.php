@extends('layout')

@section('content')

<h2>Edit Supplier</h2>

<form method="POST" action="/supplier/{{ $supplier->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="nama" value="{{ $supplier->nama }}"><br><br>
    <input type="text" name="alamat" value="{{ $supplier->alamat }}"><br><br>
    <input type="text" name="no_hp" value="{{ $supplier->no_hp }}"><br><br>

    <button class="btn">Update</button>
</form>

@endsection