<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->status === 'aktif') {
            $query->where('stok', '>', 5);
        } elseif ($request->status === 'rendah') {
            $query->where('stok', '>', 0)->where('stok', '<=', 5);
        } elseif ($request->status === 'habis') {
            $query->where('stok', 0);
        }

        if ($request->sort === 'harga_desc') {
            $query->orderBy('harga', 'desc');
        } elseif ($request->sort === 'stok_asc') {
            $query->orderBy('stok', 'asc');
        } else {
            $query->latest();
        }

        $data        = $query->paginate(10)->withQueryString();
        $totalProduk = Produk::count();
        $totalStok   = Produk::sum('stok');
        $stokRendah  = Produk::where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $totalNilai  = Produk::selectRaw('SUM(harga * stok) as total')->value('total') ?? 0;
        $kategoris   = ['Dress', 'Atasan', 'Bawahan', 'Outer', 'Aksesoris'];

        return view('produk.index', compact(
            'data', 'totalProduk', 'totalStok', 'stokRendah', 'totalNilai', 'kategoris'
        ));
    }

    public function create()
    {
        $kategoris = ['Dress', 'Atasan', 'Bawahan', 'Outer', 'Aksesoris'];
        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'nullable|string',
            'warna'    => 'nullable|string',
            'ukuran'   => 'nullable|string',
            'deskripsi'=> 'nullable|string',
            'harga'    => 'required|numeric',
            'stok'     => 'required|integer',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('nama', 'kategori', 'warna', 'ukuran', 'deskripsi', 'harga', 'stok');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        Produk::create($data);
        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data      = Produk::findOrFail($id);
        $kategoris = ['Dress', 'Atasan', 'Bawahan', 'Outer', 'Aksesoris'];
        return view('produk.edit', compact('data', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'kategori' => 'nullable|string',
            'warna'    => 'nullable|string',
            'ukuran'   => 'nullable|string',
            'deskripsi'=> 'nullable|string',
            'harga'    => 'required|numeric',
            'stok'     => 'required|integer',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data   = $request->only('nama', 'kategori', 'warna', 'ukuran', 'deskripsi', 'harga', 'stok');

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);
        return redirect('/produk')->with('success', 'Produk berhasil diupdate!');
    }

    public function delete($id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();
        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }

    public function exportPage()
    {
        return view('produk.export');
    }

    public function exportDownload(Request $request)
    {
        $query = Produk::query();

        if ($request->status === 'aktif') {
            $query->where('stok', '>', 5);
        } elseif ($request->status === 'rendah') {
            $query->where('stok', '>', 0)->where('stok', '<=', 5);
        } elseif ($request->status === 'habis') {
            $query->where('stok', 0);
        }

        $data     = $query->get();
        $filename = "Data_Produk_Molins_" . date('Ymd') . ".csv";

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID SKU', 'Nama Produk', 'Kategori', 'Warna', 'Ukuran', 'Harga', 'Stok', 'Total Nilai']);
            foreach ($data as $row) {
                fputcsv($file, [
                    'SKU-' . str_pad($row->id, 3, '0', STR_PAD_LEFT),
                    $row->nama,
                    $row->kategori ?? '-',
                    $row->warna ?? '-',
                    $row->ukuran ?? '-',
                    $row->harga,
                    $row->stok,
                    $row->harga * $row->stok,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ]);
    }
}