<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $toko = Pengaturan::first();
        return view('pengaturan', compact('toko'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('foto')) {
            if ($user->foto) Storage::disk('public')->delete($user->foto);
            $user->foto = $request->file('foto')->store('profil', 'public');
        }

        $user->save();
        return redirect('/pengaturan?tab=profil')->with('success', 'Profil berhasil diupdate!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->password_lama, Auth::user()->password)) {
            return back()->with('error_password', 'Password lama tidak sesuai!')->with('tab', 'password');
        }

        Auth::user()->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect('/pengaturan?tab=password')->with('success', 'Password berhasil diubah!');
    }

    public function updateToko(Request $request)
    {
        $request->validate([
            'nama_toko'  => 'required|string|max:255',
            'no_hp'      => 'nullable|string|max:20',
            'email_toko' => 'nullable|email',
            'instagram'  => 'nullable|string|max:100',
            'alamat'     => 'nullable|string',
            'deskripsi'  => 'nullable|string',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $toko = Pengaturan::firstOrNew([]);
        $toko->fill($request->only('nama_toko', 'no_hp', 'email_toko', 'instagram', 'alamat', 'deskripsi'));

        if ($request->hasFile('logo')) {
            if ($toko->logo) Storage::disk('public')->delete($toko->logo);
            $toko->logo = $request->file('logo')->store('toko', 'public');
        }

        $toko->save();
        return redirect('/pengaturan?tab=toko')->with('success', 'Informasi toko berhasil disimpan!');
    }

    public function profilPelanggan()
{
    return view('toko.profil', ['user' => Auth::user()]);
}

public function updateProfilPelanggan(Request $request)
{
    $request->validate([
        'name'   => 'required|string|max:255',
        'no_hp'  => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
        'foto'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user = Auth::user();
    $user->name   = $request->name;
    $user->no_hp  = $request->no_hp;
    $user->alamat = $request->alamat;

    if ($request->hasFile('foto')) {
        if ($user->foto) Storage::disk('public')->delete($user->foto);
        $user->foto = $request->file('foto')->store('profil', 'public');
    }

    $user->save();
    return redirect('/profil')->with('success', 'Profil berhasil diupdate!');
}
}