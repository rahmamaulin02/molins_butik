<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    // ======= PELANGGAN =======

    public function index(Request $request)
    {
        $query = Pesanan::where('user_id', Auth::id())->with('details.produk');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pesanan = $query->latest()->paginate(10);
        return view('toko.pesanan', compact('pesanan'));
    }

    public function detail($id)
    {
        $pesanan = Pesanan::with('details.produk')
                         ->where('user_id', Auth::id())
                         ->findOrFail($id);
        return view('toko.pesanan-detail', compact('pesanan'));
    }

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($pesanan->pembayaran !== 'transfer') {
            return back()->with('error', 'Pesanan ini tidak menggunakan transfer.');
        }

        // Hapus bukti lama jika ada
        if ($pesanan->bukti_transfer) {
            Storage::disk('public')->delete($pesanan->bukti_transfer);
        }

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $pesanan->update([
            'bukti_transfer' => $path,
            'status_bayar'   => 'menunggu_konfirmasi',
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah! Menunggu konfirmasi admin.');
    }

    // ======= ADMIN =======

    public function adminIndex(Request $request)
    {
        $query = Pesanan::with('user', 'details.produk');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_pesanan', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $pesanan        = $query->latest()->paginate(15);
        $totalPesanan   = Pesanan::count();
        $totalMenunggu  = Pesanan::where('status', 'menunggu')->count();
        $totalDiproses  = Pesanan::where('status', 'diproses')->count();
        $totalDikirim   = Pesanan::where('status', 'dikirim')->count();
        $totalSelesai   = Pesanan::where('status', 'selesai')->count();

        return view('pesanan', compact(
            'pesanan', 'totalPesanan', 'totalMenunggu',
            'totalDiproses', 'totalDikirim', 'totalSelesai'
        ));
    }

    public function adminDetail($id)
    {
        $pesanan = Pesanan::with('user', 'details.produk')->findOrFail($id);
        return view('pesanan-detail-admin', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        // Cegah proses jika transfer belum dikonfirmasi
        if (
            $pesanan->pembayaran === 'transfer' &&
            $pesanan->status_bayar !== 'sudah_bayar' &&
            in_array($request->status, ['Diproses', 'Dikirim', 'Selesai'])
        ) {
            return back()->with('error', 'Pembayaran belum dikonfirmasi! Konfirmasi pembayaran terlebih dahulu.');
        }

        $pesanan->update(['status' => strtolower($request->status)]);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function konfirmasiBayar($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        if ($pesanan->status_bayar === 'sudah_bayar') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi sebelumnya.');
        }

        $pesanan->update([
            'status_bayar' => 'sudah_bayar',
            'status'       => 'diproses',
        ]);

        \App\Models\Keuangan::create([
            'jenis'      => 'masuk',
            'keterangan' => 'Pembayaran pesanan ' . $pesanan->kode_pesanan,
            'nominal'    => $pesanan->total_harga,
            'pesanan_id' => $pesanan->id,
            'user_id'    => $pesanan->user_id,
        ]);

        return back()->with('success', 'Pembayaran dikonfirmasi! Pesanan otomatis diproses.');
    }
}