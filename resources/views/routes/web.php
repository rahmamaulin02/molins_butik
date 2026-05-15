<?php
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

Route::get('/', function () {
    if (Auth::check()) {
        return (Auth::user()->role === 'owner' || Auth::user()->role === 'admin') 
            ? redirect('/dashboard') : redirect('/toko');
    }
    return redirect('/login');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return (Auth::user()->role === 'owner' || Auth::user()->role === 'admin') 
            ? redirect('/dashboard') : redirect('/toko');
    }
    return view('login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    if (Auth::attempt($request->only('email', 'password'))) {
        $role = Auth::user()->role;
        return ($role === 'owner' || $role === 'admin') ? redirect('/dashboard') : redirect('/toko');
    }
    return back()->with('error', 'Email atau password salah.');
});

Route::get('/register', function () {
    if (Auth::check()) return redirect('/toko');
    return view('register');
});

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);
    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'role' => 'pelanggan',
    ]);
    Auth::login($user);
    return redirect('/toko');
});

Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/owner/laporan', [OwnerController::class, 'laporan']);
    Route::get('/owner/users', [OwnerController::class, 'users']);
    Route::post('/owner/users/update-role/{id}', [OwnerController::class, 'updateRole']);
    Route::post('/owner/users/delete/{id}', [OwnerController::class, 'deleteUser']);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        $totalProduk = Produk::count();
        $stokHampirHabis = Produk::where('stok', '<=', 5)->where('stok', '>', 0)->get();
        $stokHabis = Produk::where('stok', 0)->count();
        $produkTerbaru = Produk::latest()->take(5)->get();
        return view('dashboard', compact('totalProduk', 'stokHampirHabis', 'stokHabis', 'produkTerbaru'));
    });
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/create', [ProdukController::class, 'create']);
    Route::post('/produk/store', [ProdukController::class, 'store']);
    Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);
    Route::post('/produk/update/{id}', [ProdukController::class, 'update']);
    Route::get('/produk/delete/{id}', [ProdukController::class, 'delete']);
    Route::get('/produk/detail/{id}', [ProdukController::class, 'detail']);
    Route::post('/produk/update-stok/{id}', [ProdukController::class, 'updateStok']);
    Route::get('/supplier', [SuplierController::class, 'index']);
    Route::get('/karyawan', [KaryawanController::class, 'index']);
    Route::get('/pengaturan', [PengaturanController::class, 'index']);
});

Route::middleware('auth')->group(function () {
    Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
    Route::get('/toko/{id}', [TokoController::class, 'detail']);
    Route::get('/keranjang', [KeranjangController::class, 'index']);
    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah']);
    Route::post('/keranjang/hapus/{id}', [KeranjangController::class, 'hapus']);
    Route::post('/keranjang/update/{id}', [KeranjangController::class, 'update']);
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/pesanan', [PesananController::class, 'index']);
    Route::get('/profil', [PengaturanController::class, 'profilPelanggan']);
});

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->middleware('auth');