<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $kategoris = Produk::whereNotNull('kategori')->distinct()->pluck('kategori');

        $query = Produk::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $produk = $query->latest()->paginate(8);

        return view('toko.index', compact('produk', 'kategoris'));
    }

    public function produk(Request $request)
{
    $search = $request->input('search');
    $kategori = $request->input('kategori');

    $kategoris = \App\Models\Produk::whereNotNull('kategori')->distinct()->pluck('kategori');

    $query = \App\Models\Produk::query();

    if ($search) {
        $query->where('nama', 'like', "%{$search}%");
    }

    if ($kategori) {
        $query->where('kategori', $kategori);
    }

    $produk = $query->latest()->paginate(12);

    return view('toko.produk', compact('produk', 'kategoris'));
}

    public function detail($id)
    {
        $produk = Produk::findOrFail($id);
        
        // Mengambil produk serupa berdasarkan kategori yang sama
        $related = Produk::where('kategori', $produk->kategori)
                         ->where('id', '!=', $id)
                         ->limit(4)
                         ->get();

        return view('toko.detail', compact('produk', 'related'));
    }
}