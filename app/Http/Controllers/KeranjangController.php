<?php
namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
                          ->where('user_id', Auth::id())
                          ->get();
        $total = $items->sum(fn($i) => $i->produk->harga * $i->qty);

        return view('toko.keranjang', compact('items', 'total'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty'       => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $item = Keranjang::where('user_id', Auth::id())
                         ->where('produk_id', $request->produk_id)
                         ->first();

        if ($item) {
            $item->update(['qty' => $item->qty + $request->qty]);
        } else {
            Keranjang::create([
                'user_id'   => Auth::id(),
                'produk_id' => $request->produk_id,
                'qty'       => $request->qty,
            ]);
        }

        return redirect('/keranjang')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $item = Keranjang::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $item->update(['qty' => max(1, $request->qty)]);
        return back();
    }

    public function hapus($id)
    {
        Keranjang::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Produk dihapus dari keranjang!');
    }
}