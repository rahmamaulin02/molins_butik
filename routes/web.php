<?php
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

// ======= ROOT REDIRECT =======
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'owner' || $role === 'admin') return redirect('/dashboard');
        return redirect('/toko');
    }
    return redirect('/login');
});

// ======= LOGIN & REGISTER =======
Route::get('/login', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'owner' || $role === 'admin') return redirect('/dashboard');
        return redirect('/toko');
    }
    return view('login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    if (Auth::attempt($request->only('email', 'password'))) {
        $role = Auth::user()->role;
        if ($role === 'owner' || $role === 'admin') return redirect('/dashboard');
        return redirect('/toko');
    }
    return back()->with('error', 'Email atau password salah.');
});

Route::get('/register', function () {
    if (Auth::check()) return redirect('/toko');
    return view('register');
});

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    \App\Models\User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
        'role'     => 'pelanggan',
    ]);

    return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
});

// ======= OWNER ONLY =======
Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/owner/laporan',                     [OwnerController::class, 'laporan']);
    Route::get('/owner/laporan/export',              [OwnerController::class, 'exportLaporan']);
    Route::get('/owner/users',                       [OwnerController::class, 'users']);
    Route::post('/owner/users/update-role/{id}',     [OwnerController::class, 'updateRole']);
    Route::post('/owner/users/delete/{id}',          [OwnerController::class, 'deleteUser']);
    Route::get('/owner/laporan/pdf', [OwnerController::class, 'cetakPdf']);
    });

// ======= ADMIN & OWNER =======
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', function () {
        $totalProduk     = Produk::count();
        $stokHampirHabis = Produk::where('stok', '<=', 5)->where('stok', '>', 0)->get();
        $stokHabis       = Produk::where('stok', 0)->count();
        $produkTerbaru   = Produk::latest()->take(5)->get();
        return view('dashboard', compact('totalProduk', 'stokHampirHabis', 'stokHabis', 'produkTerbaru'));
    });

    // Produk
    Route::get('/produk',                   [ProdukController::class, 'index']);
    Route::get('/produk/create',            [ProdukController::class, 'create']);
    Route::post('/produk/store',            [ProdukController::class, 'store']);
    Route::get('/produk/edit/{id}',         [ProdukController::class, 'edit']);
    Route::post('/produk/update/{id}',      [ProdukController::class, 'update']);
    Route::get('/produk/delete/{id}',       [ProdukController::class, 'delete']);
    Route::get('/produk/detail/{id}',       [ProdukController::class, 'detail']);
    Route::post('/produk/update-stok/{id}', [ProdukController::class, 'updateStok']);
    Route::post('/produk/bulk-delete',      [ProdukController::class, 'bulkDelete']);
    Route::get('/produk/export',            [ProdukController::class, 'exportPage']);
    Route::post('/produk/export/download',  [ProdukController::class, 'exportDownload']);
    Route::post('/produk/import',           [ProdukController::class, 'import']);

    // Supplier
    Route::get('/supplier/create',          [SuplierController::class, 'create']);
    Route::get('/supplier',                 [SuplierController::class, 'index']);
    Route::post('/supplier/store',          [SuplierController::class, 'store']);
    Route::resource('supplier', SuplierController::class)->except(['index', 'store']);

    // Karyawan
    Route::get('/karyawan',                 [KaryawanController::class, 'index']);
    Route::post('/karyawan/store',          [KaryawanController::class, 'store']);
    Route::post('/karyawan/update/{id}',    [KaryawanController::class, 'update']);
    Route::get('/karyawan/delete/{id}',     [KaryawanController::class, 'delete']);

    // Pesanan Admin
    Route::get('/admin/pesanan',                        [PesananController::class, 'adminIndex']);
    Route::get('/admin/pesanan/{id}',                   [PesananController::class, 'adminDetail']);
    Route::post('/admin/pesanan/status/{id}',           [PesananController::class, 'updateStatus']);
    Route::post('/admin/pesanan/konfirmasi-bayar/{id}', [PesananController::class, 'konfirmasiBayar']);

    // Pengaturan
    Route::get('/pengaturan',               [PengaturanController::class, 'index']);
    Route::post('/pengaturan/profil',       [PengaturanController::class, 'updateProfil']);
    Route::post('/pengaturan/password',     [PengaturanController::class, 'updatePassword']);
    Route::post('/pengaturan/toko',         [PengaturanController::class, 'updateToko']);
});

// ======= PELANGGAN =======
Route::middleware('auth')->group(function () {
    Route::get('/toko',                      [TokoController::class, 'index']);
    Route::get('/toko/produk',               [TokoController::class, 'produk']);
    Route::get('/toko/lokasi',               function () { return view('toko.lokasi'); });
    Route::get('/toko/{id}',                 [TokoController::class, 'detail']);
    Route::get('/keranjang',                 [KeranjangController::class, 'index']);
    Route::post('/keranjang/tambah',         [KeranjangController::class, 'tambah']);
    Route::post('/keranjang/hapus/{id}',     [KeranjangController::class, 'hapus']);
    Route::post('/keranjang/update/{id}',    [KeranjangController::class, 'update']);
    Route::get('/checkout',                  [CheckoutController::class, 'index']);
    Route::post('/checkout',                 [CheckoutController::class, 'store']);
    Route::get('/pesanan',                   [PesananController::class, 'index']);
    Route::get('/pesanan/{id}',              [PesananController::class, 'detail']);
    Route::get('/profil',                    [PengaturanController::class, 'profilPelanggan']);
    Route::post('/profil/update',            [PengaturanController::class, 'updateProfilPelanggan']);

    // Upload bukti transfer oleh pelanggan
    Route::post('/pesanan/{id}/upload-bukti', [PesananController::class, 'uploadBukti'])->name('pesanan.upload-bukti');

    // Konfirmasi bayar oleh admin
    Route::post('/admin/pesanan/{id}/konfirmasi-bayar', [PesananController::class, 'konfirmasiBayar'])->name('admin.pesanan.konfirmasi-bayar');
});

// ======= LOGOUT =======
Route::middleware('auth')->get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});