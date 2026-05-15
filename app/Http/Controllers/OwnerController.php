<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function laporan(Request $request)
    {
        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        $pesanan = Pesanan::with('user')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $totalPendapatan  = $pesanan->where('status', 'selesai')->sum('total_harga');
        $totalPesanan     = $pesanan->count();
        $pesananSelesai   = $pesanan->where('status', 'selesai')->count();
        $pesananMenunggu  = $pesanan->where('status', 'menunggu')->count();

        $grafikData = [];
        for ($i = 1; $i <= 12; $i++) {
            $grafikData[] = Pesanan::where('status', 'selesai')
                ->whereMonth('created_at', $i)
                ->whereYear('created_at', $tahun)
                ->sum('total_harga');
        }

        $produkTerlaris = \App\Models\DetailPesanan::with('produk')
            ->selectRaw('produk_id, SUM(qty) as total_qty')
            ->groupBy('produk_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        return view('owner.laporan', compact(
            'pesanan', 'totalPendapatan', 'totalPesanan',
            'pesananSelesai', 'pesananMenunggu',
            'grafikData', 'produkTerlaris', 'bulan', 'tahun'
        ));
    }

    public function exportLaporan(Request $request)
{
    $bulan = (int) ($request->bulan ?? date('m'));
    $tahun = (int) ($request->tahun ?? date('Y'));

    $pesanan = Pesanan::with('user', 'details.produk')
        ->whereMonth('created_at', $bulan)
        ->whereYear('created_at', $tahun)
        ->latest()
        ->get();

    $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    $filename = "Laporan_Pesanan_{$namaBulan[$bulan]}_{$tahun}.xls";

    $totalPendapatan = $pesanan->where('status', 'selesai')->sum('total_harga');

    $output = '';
    $output .= '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">';
    $output .= '<head><meta charset="UTF-8">';
    $output .= '<xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
    $output .= '<x:Name>Laporan Pesanan</x:Name>';
    $output .= '<x:WorksheetOptions>';
    $output .= '<x:Selected/>';
    // MENGAKTIFKAN PROTEKSI SHEET (Mencegah edit sel)
    $output .= '<x:ProtectContents>True</x:ProtectContents>';
    $output .= '<x:ProtectObjects>True</x:ProtectObjects>';
    $output .= '<x:ProtectScenarios>True</x:ProtectScenarios>';
    $output .= '</x:WorksheetOptions>';
    $output .= '</x:ExcelWorksheet></x:ExcelWorksheets>';
    // MENGAKTIFKAN PROTEKSI WORKBOOK (Mencegah ubah struktur/hapus sheet)
    $output .= '<x:ProtectStructure>True</x:ProtectStructure>';
    $output .= '<x:ProtectWindows>True</x:ProtectWindows>';
    $output .= '</x:ExcelWorkbook></xml>';
    $output .= '<style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h2 { color: #831843; margin-bottom: 4px; }
        p { color: #666; margin: 0 0 12px 0; font-size: 11px; }
        table { border-collapse: collapse; width: 100%; }
        th {
            background-color: #831843;
            color: white;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #6b1434;
        }
        td {
            padding: 7px 10px;
            border: 1px solid #e0c8d0;
            vertical-align: top;
        }
        tr:nth-child(even) td { background-color: #fff5f8; }
        .total-row td { background-color: #fce4ec; font-weight: bold; }
        .summary td { border: none; padding: 3px 10px; background: none; }
    </style>';
    $output .= '</head><body>';

    $output .= "<h2>Laporan Pesanan — {$namaBulan[$bulan]} {$tahun}</h2>";
    $output .= "<p>Molins Butik &nbsp;|&nbsp; Dicetak: " . date('d/m/Y H:i') . "</p>";

    $output .= '<table class="summary">';
    $output .= '<tr><td style="font-weight:bold; color:#831843; width:160px;">Total Pesanan</td><td>: ' . $pesanan->count() . ' pesanan</td></tr>';
    $output .= '<tr><td style="font-weight:bold; color:#831843;">Total Pendapatan</td><td>: Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td></tr>';
    $output .= '</table><br>';

    $output .= '<table>';
    $output .= '<thead><tr>
        <th>No</th>
        <th>Kode Pesanan</th>
        <th>Pelanggan</th>
        <th>Produk</th>
        <th>Total Item</th>
        <th>Pembayaran</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr></thead><tbody>';

    $no = 1;
    $grandTotal = 0;
    foreach ($pesanan as $p) {
        $produkList  = $p->details->map(fn($d) => ($d->produk->nama ?? '-') . ' (x' . $d->qty . ')')->implode(', ');
        $totalItem   = $p->details->sum('qty');
        $grandTotal += $p->total_harga;

        $output .= "<tr>
            <td>{$no}</td>
            <td>{$p->kode_pesanan}</td>
            <td>" . ($p->user->name ?? '-') . "</td>
            <td>{$produkList}</td>
            <td style='text-align:center;'>{$totalItem}</td>
            <td>" . ucfirst($p->pembayaran) . "</td>
            <td>Rp " . number_format($p->total_harga, 0, ',', '.') . "</td>
            <td>" . ucfirst($p->status) . "</td>
            <td>" . $p->created_at->format('d/m/Y H:i') . "</td>
        </tr>";
        $no++;
    }

    $output .= "<tr class='total-row'>
        <td colspan='6' style='text-align:right;'>GRAND TOTAL</td>
        <td>Rp " . number_format($grandTotal, 0, ',', '.') . "</td>
        <td colspan='2'></td>
    </tr>";

    $output .= '</tbody></table></body></html>';

    return response($output, 200, [
        'Content-Type'        => 'application/vnd.ms-excel',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
        'Pragma'              => 'no-cache',
        'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
        'Expires'             => '0',
    ]);
}
    public function cetakPdf(Request $request)
{
    $bulan = (int) ($request->bulan ?? date('m'));
    $tahun = (int) ($request->tahun ?? date('Y'));

    $pesanan = Pesanan::with('user', 'details.produk')
        ->whereMonth('created_at', $bulan)
        ->whereYear('created_at', $tahun)
        ->latest()
        ->get();

    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                  'Juli','Agustus','September','Oktober','November','Desember'];

    $totalPendapatan = $pesanan->where('status', 'selesai')->sum('total_harga');
    $totalPesanan    = $pesanan->count();
    $pesananSelesai  = $pesanan->where('status', 'selesai')->count();
    $pesananMenunggu = $pesanan->where('status', 'menunggu')->count();

    return view('owner.laporan-pdf', compact(
        'pesanan', 'totalPendapatan', 'totalPesanan',
        'pesananSelesai', 'pesananMenunggu',
        'namaBulan', 'bulan', 'tahun'
    ));
}

    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('owner.users', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa mengubah role diri sendiri!');
        }
        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role berhasil diubah!');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}