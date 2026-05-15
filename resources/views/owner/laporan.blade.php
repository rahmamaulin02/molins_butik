@extends('layout')

@section('content')

<div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center;">
    <h2 style="font-size:22px; font-weight:600; color:#831843; margin:0;">Laporan Keuangan 📊</h2>
    <div style="display:flex; gap:8px; align-items:center;">
    <form method="GET" action="/owner/laporan" style="display:flex; gap:8px; align-items:center;">
        <select name="bulan" style="border:1px solid #e0c8d0; border-radius:8px; padding:7px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                <option value="{{ $i+1 }}" {{ $bulan == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
        <select name="tahun" style="border:1px solid #e0c8d0; border-radius:8px; padding:7px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
            @for($y = date('Y'); $y >= date('Y')-3; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="btn" style="padding:7px 16px;">Filter</button>
    </form>
    <a href="/owner/laporan/export?bulan={{ $bulan }}&tahun={{ $tahun }}"
       style="display:inline-flex; align-items:center; gap:6px; padding:7px 16px;
              background:#2e7d32; color:white; border-radius:8px; font-size:13px;
              text-decoration:none; font-family:'Poppins',sans-serif; transition:0.2s;"
       onmouseover="this.style.background='#1b5e20'"
       onmouseout="this.style.background='#2e7d32'">
        <i class="fa fa-file-excel"></i> Export Excel
    </a>
    <a href="/owner/laporan/pdf?bulan={{ $bulan }}&tahun={{ $tahun }}" target="_blank"
       style="display:inline-flex; align-items:center; gap:6px; padding:7px 16px;
              background:#c62828; color:white; border-radius:8px; font-size:13px;
              text-decoration:none; font-family:'Poppins',sans-serif; transition:0.2s;"
       onmouseover="this.style.background='#8b0000'"
       onmouseout="this.style.background='#c62828'">
        <i class="fa fa-file-pdf"></i> Cetak PDF
    </a>
    </div>
</div>

{{-- Stat Cards --}}
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:20px;">
    <div style="background:white; border-radius:10px; padding:14px 16px; border-left:4px solid #ec4899; border:1px solid #f5dde6; border-left:4px solid #ec4899;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Pendapatan</div>
        <div style="font-size:15px; font-weight:600; color:#ec4899;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6; border-left:4px solid #3b82f6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Pesanan</div>
        <div style="font-size:22px; font-weight:600; color:#831843;">{{ $totalPesanan }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6; border-left:4px solid #34d399;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Pesanan Selesai</div>
        <div style="font-size:22px; font-weight:600; color:#2e7d32;">{{ $pesananSelesai }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6; border-left:4px solid #f59e0b;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Menunggu</div>
        <div style="font-size:22px; font-weight:600; color:#92400e;">{{ $pesananMenunggu }}</div>
    </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:14px; margin-bottom:20px;">
    {{-- Grafik --}}
    <div style="background:white; border-radius:12px; padding:18px; border:1px solid #f5dde6;">
        <div style="font-size:14px; font-weight:600; color:#831843; margin-bottom:14px;">Grafik Pendapatan {{ $tahun }}</div>
        <canvas id="grafikPendapatan" height="120"></canvas>
    </div>

    {{-- Produk Terlaris --}}
    <div style="background:white; border-radius:12px; padding:18px; border:1px solid #f5dde6;">
        <div style="font-size:14px; font-weight:600; color:#831843; margin-bottom:12px;">Produk Terlaris</div>
        @forelse($produkTerlaris as $p)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:7px 0; border-bottom:1px solid #fce4ec; font-size:13px;">
            <span>{{ $p->produk->nama ?? '-' }}</span>
            <span style="background:#fce7f3; color:#9d174d; padding:2px 8px; border-radius:10px; font-size:11px;">{{ $p->total_qty }} terjual</span>
        </div>
        @empty
        <div style="font-size:13px; color:#bbb; text-align:center; padding:20px 0;">Belum ada data</div>
        @endforelse
    </div>
</div>

{{-- Tabel Pesanan --}}
<div style="background:white; border-radius:12px; border:1px solid #f5dde6; overflow:hidden;">
    <div style="padding:14px 16px; border-bottom:1px solid #fce4ec;">
        <div style="font-size:14px; font-weight:600; color:#831843;">Riwayat Pesanan Bulan Ini</div>
    </div>
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#fce4ec;">
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Kode</th>
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Pelanggan</th>
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Total</th>
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Pembayaran</th>
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Status</th>
                <th style="padding:10px 14px; text-align:left; font-size:11px; color:#831843;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $p)
            <tr style="border-top:1px solid #fce4ec;" onmouseover="this.style.background='#fff5f8'" onmouseout="this.style.background='white'">
                <td style="padding:10px 14px; font-weight:500;">{{ $p->kode_pesanan }}</td>
                <td style="padding:10px 14px;">{{ $p->user->name ?? '-' }}</td>
                <td style="padding:10px 14px; color:#ec4899; font-weight:600;">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td style="padding:10px 14px;">{{ ucfirst($p->pembayaran) }}</td>
                <td style="padding:10px 14px;">
                    @php
                        $warna = [
                            'menunggu'   => 'background:#fff3e0;color:#e65100;',
                            'diproses'   => 'background:#e3f2fd;color:#1565c0;',
                            'dikirim'    => 'background:#f3e5f5;color:#6a1b9a;',
                            'selesai'    => 'background:#e8f5e9;color:#2e7d32;',
                            'dibatalkan' => 'background:#feecec;color:#c62828;',
                        ];
                    @endphp
                    <span style="{{ $warna[$p->status] ?? '' }} padding:3px 10px; border-radius:20px; font-size:11px;">{{ ucfirst($p->status) }}</span>
                </td>
                <td style="padding:10px 14px; color:#999; font-size:11px;">{{ $p->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="padding:30px; text-align:center; color:#bbb;">Belum ada pesanan bulan ini</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('grafikPendapatan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'],
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($grafikData),
            backgroundColor: 'rgba(236,72,153,0.2)',
            borderColor: '#ec4899',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>

@endsection