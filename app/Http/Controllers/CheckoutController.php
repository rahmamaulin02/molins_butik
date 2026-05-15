<?php
namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('produk')
                          ->where('user_id', Auth::id())
                          ->get();

        if ($items->isEmpty()) {
            return redirect('/keranjang')->with('error', 'Keranjang kosong!');
        }

        $total = $items->sum(fn($i) => $i->produk->harga * $i->qty);
        return view('toko.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat_kirim' => 'required|string',
            'no_hp'        => 'required|string|max:20',
            'pembayaran'   => 'required|in:transfer,cod',
            'bank'         => 'required_if:pembayaran,transfer|nullable|string',
            'catatan'      => 'nullable|string',
        ]);

        $items = Keranjang::with('produk')
                          ->where('user_id', Auth::id())
                          ->get();

        if ($items->isEmpty()) {
            return redirect('/keranjang')->with('error', 'Keranjang kosong!');
        }

        $total = $items->sum(fn($i) => $i->produk->harga * $i->qty);
        if ($total < 300000) $total += 15000;

        $pesanan = Pesanan::create([
            'user_id'      => Auth::id(),
            'kode_pesanan' => 'ORD-' . strtoupper(uniqid()),
            'alamat_kirim' => $request->alamat_kirim,
            'no_hp'        => $request->no_hp,
            'pembayaran'   => $request->pembayaran,
            'bank'         => $request->pembayaran == 'transfer' ? $request->bank : null,
            'bukti_transfer' => null,
            'status_bayar' => $request->pembayaran == 'cod' ? 'sudah_bayar' : 'belum_bayar',
            'total_harga'  => $total,
            'catatan'      => $request->catatan,
            'status'       => 'menunggu',
        ]);

        foreach ($items as $item) {
            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'produk_id'  => $item->produk_id,
                'qty'        => $item->qty,
                'harga'      => $item->produk->harga,
            ]);
            $item->produk->decrement('stok', $item->qty);
        }

        Keranjang::where('user_id', Auth::id())->delete();

        return redirect('/pesanan/' . $pesanan->id)
               ->with('success', 'Pesanan berhasil dibuat! Kode: ' . $pesanan->kode_pesanan);
    }
}