<!DOCTYPE html>
<html>
<head>
    <title>Molins Butik</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ffd6e8, #fce4ec);
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #ff7eb3, #ff4d94);
            color: white;
            padding: 25px 20px;
            display: flex;
            flex-direction: column;
        }
        .sidebar h2 { margin: 0 0 4px; font-weight: 600; font-size: 18px; }
        .sidebar .subtitle { font-size: 12px; opacity: 0.8; margin-bottom: 24px; }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            padding: 11px 14px;
            margin: 4px 0;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 14px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.25);
            padding-left: 18px;
        }
        .sidebar a i { width: 18px; text-align: center; }
        .sidebar .logout-area { margin-top: auto; }
        .content { margin-left: 260px; padding: 30px; }

        /* TABLE */
        table { width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; }
        th { background:#ffb6c1; font-size:13px; font-weight:600; }
        th, td { padding:12px; border:1px solid #eee; font-size:13px; }

        /* BUTTON */
        .btn {
            background:#ff4d94; color:white; padding:8px 14px;
            border:none; border-radius:8px; text-decoration:none;
            font-size:13px; transition:0.3s; display:inline-block;
        }
        .btn:hover { background:#ff2e7a; }
        /* Pagination */
.pagination {
    display: flex;
    gap: 4px;
    list-style: none;
    padding: 0;
    margin: 0;
}
.pagination li a,
.pagination li span {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: 1px solid #eee;
    font-size: 12px;
    color: #555;
    text-decoration: none;
}
.pagination li.active span {
    background: #f4538a;
    color: white;
    border-color: #f4538a;
}
.pagination li a:hover {
    background: #fff0f5;
}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Molins Butik 🎀</h2>
    <p class="subtitle">Admin Panel</p>

    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="fa fa-home"></i> Dashboard
    </a>
    <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">
        <i class="fa fa-box"></i> Produk
    </a>
    <a href="/supplier" class="{{ request()->is('supplier*') ? 'active' : '' }}">
        <i class="fa fa-truck"></i> Supplier
    </a>
    <a href="/karyawan" class="{{ request()->is('karyawan*') ? 'active' : '' }}">
        <i class="fa fa-users"></i> Karyawan
    </a>
<a href="/pengaturan" class="{{ request()->is('pengaturan*') ? 'active' : '' }}">
    <i class="fa fa-cog"></i> Pengaturan
</a>
<a href="/admin/pesanan" class="{{ request()->is('admin/pesanan*') ? 'active' : '' }}">
    <i class="fa fa-shopping-bag"></i> Pesanan
    @php $pesananBaru = \App\Models\Pesanan::where('status','Menunggu')->count(); @endphp
    @if($pesananBaru > 0)
        <span style="margin-left:auto; background:white; color:#ff4d94; border-radius:20px; padding:1px 8px; font-size:11px; font-weight:600;">{{ $pesananBaru }}</span>
    @endif
</a>

    @if(Auth::user()->isOwner())
    <a href="/owner/laporan" class="{{ request()->is('owner/laporan') ? 'active' : '' }}">
        <i class="fa fa-chart-line"></i> Laporan
    </a>
    <a href="/owner/users" class="{{ request()->is('owner/users') ? 'active' : '' }}">
        <i class="fa fa-users-cog"></i> Manajemen User
    </a>
    @endif

    <div class="logout-area">
        <a href="/logout">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>