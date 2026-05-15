<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan - {{ $namaBulan[$bulan] }} {{ $tahun }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; background: white; }
        .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #831843; padding-bottom: 10px; }
        .header h1 { font-size: 18px; color: #831843; margin-bottom: 4px; }
        .header p { font-size: 11px; color: #666; }
        .summary { display: flex; gap: 12px; margin-bottom: 16px; }
        .summary-card { flex: 1; border: 1px solid #f5dde6; border-radius: 8px; padding: 10px 12px; }
        .summary-card .label { font-size: 10px; color: #999; margin-bottom: 4px; }
        .summary-card .value { font-size: 14px; font-weight: bold; color: #831843; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        thead tr { background: #831843; }
        thead th { color: white; padding: 7px 8px; text-align: left; font-size: 10px; }
        tbody tr:nth-child(even) { background: #fff5f8; }
        tbody td { padding: 6px 8px; border-bottom: 1px solid #f0d8e0; font-size: 10px; }
        .total-row td { background: #fce4ec; font-weight: bold; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 10px; }
        .footer { text-align: right; font-size: 10px; color: #999; margin-top: 10px; border-top: 1px solid #f0d8e0; padding-top: 8px; }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            @page { margin: 1.5cm; size: A4 landscape; }
        }
    </style>
</head>
<body>

{{-- Tombol print (hilang saat dicetak) --}}
<div class="no-print" style="text-align:right; margin-bottom:16px;">
    <button onclick="window.print()"
        style="background:#c62828; color:white; border:none; padding:8px 20px;
               border-radius:8px; font-size:13px; cursor:pointer;">
        🖨️ Cetak / Simpan PDF
    </button>
    <button onclick="window.close()"
        style="background:#888; color:white; border:none; padding:8px 16px;
               border-radius:8px; font-size:13px; cursor:pointer; margin-left:8px;">
        Tutup
    </button>
</div>

{{-- Header --}}
<div class="header">
    <h1>Laporan Pesanan — {{ $namaBulan[$bulan] }} {{ $tahun }}</h1>
    <p>Molins Butik &nbsp;|&nbsp; Dicetak: {{ date('d/m/Y H:i') }}</p>
</div>

{{-- Summary Cards --}}
<div class="summary">
    <div class="summary-card">
        <div class="label">Total Pendapatan</div>
        <div class="value" style="color:#ec4899;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card">
        <div class="label">Total Pesanan</div>
        <div class="value">{{ $totalPesanan }}</div>
    </div>
    <div class="summary-card">
        <div class="label">Pesanan Selesai</div>
        <div class="value" style="color:#2e7d32;">{{ $pesananSelesai }}</div>
    </div>
    <div class="summary-card">
        <div class="label">Pesanan Menunggu</div>
        <div class="value" style="color:#e65100;">{{ $pesananMenunggu }}</div>
    </div>
</div>

{{-- Tabel --}}
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Pesanan</th>
            <th>Pelanggan</th>
            <th>No HP</th>
            <th>Produk</th>
            <th>Item</th>
            <th>Pembayaran</th>
            <th>Bank</th>
            <th>Status Bayar</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; $grandTotal = 0; @endphp
        @forelse($pesanan as $p)
        @php
            $grandTotal += $p->total_harga;
            $produkList  = $p->details->map(fn($d) => ($d->produk->nama ?? '-') . ' (x' . $d->qty . ')')->implode(', ');
            $totalItem   = $p->details->sum('qty');
            $statusBayar = isset($p->status_bayar)
                ? ($p->status_bayar == 'sudah_bayar' ? 'Sudah Bayar' : 'Belum Bayar')
                : '-';
            $warnaBadge  = [
                'menunggu'   => 'background:#fff3e0;color:#e65100;',
                'diproses'   => 'background:#e3f2fd;color:#1565c0;',
                'dikirim'    => 'background:#f3e5f5;color:#6a1b9a;',
                'selesai'    => 'background:#e8f5e9;color:#2e7d32;',
                'dibatalkan' => 'background:#feecec;color:#c62828;',
            ];
        @endphp
        <tr>
            <td>{{ $no++ }}</td>
            <td><strong>{{ $p->kode_pesanan }}</strong></td>
            <td>{{ $p->user->name ?? '-' }}</td>
            <td>{{ $p->no_hp }}</td>
            <td>{{ $produkList }}</td>
            <td style="text-align:center;">{{ $totalItem }}</td>
            <td>{{ ucfirst($p->pembayaran) }}</td>
            <td>{{ $p->bank ?? '-' }}</td>
            <td>{{ $statusBayar }}</td>
            <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td><span class="badge" style="{{ $warnaBadge[$p->status] ?? '' }}">{{ ucfirst($p->status) }}</span></td>
            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="12" style="text-align:center; padding:20px; color:#bbb;">Belum ada pesanan</td></tr>
        @endforelse
        <tr class="total-row">
            <td colspan="9" style="text-align:right;">GRAND TOTAL</td>
            <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>

<div class="footer">
    Laporan ini digenerate otomatis oleh sistem Molins Butik
</div>

</body>
</html>