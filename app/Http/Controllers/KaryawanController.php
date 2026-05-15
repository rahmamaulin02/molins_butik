<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('jabatan', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data          = $query->latest()->paginate(10)->withQueryString();
        $totalKaryawan = Karyawan::count();
        $totalAktif    = Karyawan::where('status', 'aktif')->count();
        $totalNonaktif = Karyawan::where('status', 'nonaktif')->count();

        return view('karyawan', compact('data', 'totalKaryawan', 'totalAktif', 'totalNonaktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'status'  => 'required|in:aktif,nonaktif',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('nama', 'jabatan', 'no_hp', 'email', 'status');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('karyawan', 'public');
        }

        Karyawan::create($data);
        return redirect('/karyawan')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'status'  => 'required|in:aktif,nonaktif',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $data     = $request->only('nama', 'jabatan', 'no_hp', 'email', 'status');

        if ($request->hasFile('foto')) {
            if ($karyawan->foto) Storage::disk('public')->delete($karyawan->foto);
            $data['foto'] = $request->file('foto')->store('karyawan', 'public');
        }

        $karyawan->update($data);
        return redirect('/karyawan')->with('success', 'Karyawan berhasil diupdate!');
    }

    public function delete($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        if ($karyawan->foto) Storage::disk('public')->delete($karyawan->foto);
        $karyawan->delete();
        return redirect('/karyawan')->with('success', 'Karyawan berhasil dihapus!');
    }
}