<h2>Edit Produk</h2>

<form method="POST" action="/produk/update/{{ $data->id }}">
@csrf
<input name="nama" value="{{ $data->nama }}"><br>
<input name="harga" value="{{ $data->harga }}"><br>
<input name="stok" value="{{ $data->stok }}"><br>
<button type="submit">Update</button>
</form>