@extends('layout')

@section('content')

{{-- Header --}}
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <h2 style="margin:0; font-size:22px; font-weight:600; color:#831843;">Data Karyawan 👩‍💼</h2>
    <button onclick="document.getElementById('modalTambah').style.display='flex'"
        class="btn">+ Tambah Karyawan</button>
</div>

{{-- Stat Cards --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:18px;">
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total Karyawan</div>
        <div style="font-size:22px; font-weight:600; color:#831843;">{{ $totalKaryawan }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Aktif</div>
        <div style="font-size:22px; font-weight:600; color:#2e7d32;">{{ $totalAktif }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Nonaktif</div>
        <div style="font-size:22px; font-weight:600; color:#e24b4a;">{{ $totalNonaktif }}</div>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="/karyawan" style="display:flex; gap:8px; margin-bottom:14px; flex-wrap:wrap; align-items:center;">
    <div style="position:relative; flex:1; min-width:180px; max-width:280px;">
        <i class="fa fa-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#bbb; font-size:12px;"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau jabatan..."
            style="width:100%; padding:8px 12px 8px 30px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
    </div>
    <select name="status" style="border:1px solid #e0c8d0; border-radius:8px; padding:8px 10px; font-size:13px; font-family:'Poppins',sans-serif;">
        <option value="">Semua Status</option>
        <option value="aktif"    {{ request('status')=='aktif'    ? 'selected':'' }}>Aktif</option>
        <option value="nonaktif" {{ request('status')=='nonaktif' ? 'selected':'' }}>Nonaktif</option>
    </select>
    <button type="submit" class="btn" style="padding:8px 16px;">Filter</button>
    <a href="/karyawan" style="padding:8px 14px; border-radius:8px; border:1px solid #ec4899; color:#ec4899; font-size:13px; text-decoration:none;">Reset</a>
</form>

{{-- Notifikasi --}}
@if(session('success'))
<div style="background:#e8f5e9; color:#2e7d32; padding:10px 16px; border-radius:8px; margin-bottom:14px; font-size:13px; border:1px solid #c8e6c9;">
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

{{-- Tabel --}}
<div style="background:white; border-radius:12px; border:1px solid #f5dde6; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#fce4ec;">
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Karyawan</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Jabatan</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Kontak</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Status</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $k)
            <tr style="border-top:1px solid #fce4ec;" onmouseover="this.style.background='#fff5f8'" onmouseout="this.style.background='white'">

                {{-- Foto + Nama --}}
                <td style="padding:11px 14px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:40px; height:40px; border-radius:50%; overflow:hidden; background:#fce4ec; flex-shrink:0; border:1px solid #f5dde6; display:flex; align-items:center; justify-content:center;">
                            @if($k->foto)
                                <img src="{{ asset('storage/' . $k->foto) }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <span style="font-weight:600; color:#ec4899; font-size:14px;">{{ strtoupper(substr($k->nama,0,1)) }}</span>
                            @endif
                        </div>
                        <div>
                            <div style="font-weight:500; color:#1a1a1a;">{{ $k->nama }}</div>
                            <div style="font-size:11px; color:#bbb;">ID-{{ str_pad($k->id, 3, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </td>

                {{-- Jabatan --}}
                <td style="padding:11px 14px;">
                    <span style="background:#fce7f3; color:#9d174d; padding:3px 10px; border-radius:20px; font-size:11px;">{{ $k->jabatan }}</span>
                </td>

                {{-- Kontak --}}
                <td style="padding:11px 14px;">
                    <div style="font-size:12px;">{{ $k->no_hp ?? '-' }}</div>
                    <div style="font-size:11px; color:#bbb;">{{ $k->email ?? '-' }}</div>
                </td>

                {{-- Status --}}
                <td style="padding:11px 14px;">
                    @if($k->status === 'aktif')
                        <span style="background:#e8f5e9; color:#2e7d32; padding:3px 10px; border-radius:20px; font-size:11px;">Aktif</span>
                    @else
                        <span style="background:#feecec; color:#c62828; padding:3px 10px; border-radius:20px; font-size:11px;">Nonaktif</span>
                    @endif
                </td>

                {{-- Aksi --}}
                <td style="padding:11px 14px;">
                    <button onclick="bukaModalEdit({{ $k->id }}, '{{ $k->nama }}', '{{ $k->jabatan }}', '{{ $k->no_hp }}', '{{ $k->email }}', '{{ $k->status }}')"
                        style="color:#1565c0; background:none; border:none; cursor:pointer; font-size:12px; text-decoration:underline; padding:0; font-family:'Poppins',sans-serif;">Edit</button>
                    <span style="color:#ddd; margin:0 4px;">|</span>
                    <a href="/karyawan/delete/{{ $k->id }}" onclick="return confirm('Hapus karyawan ini?')"
                        style="color:#e24b4a; text-decoration:underline; font-size:12px;">Hapus</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:30px; text-align:center; color:#bbb; font-size:13px;">
                    <i class="fa fa-users" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                    Belum ada karyawan. Tambah sekarang!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:12px 14px; border-top:1px solid #fce4ec; display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:12px; color:#999;">Menampilkan {{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} karyawan</span>
        {{ $data->links() }}
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div id="modalTambah" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:14px; padding:24px; width:100%; max-width:460px; margin:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h3 style="margin:0; font-size:16px; font-weight:600; color:#831843;">Tambah Karyawan</h3>
            <button onclick="document.getElementById('modalTambah').style.display='none'"
                style="background:none; border:none; font-size:18px; cursor:pointer; color:#999;">✕</button>
        </div>
        <form method="POST" action="/karyawan/store" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Nama Lengkap</label>
                <input type="text" name="nama" required style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Jabatan</label>
                <input type="text" name="jabatan" required style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px;">
                <div>
                    <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">No. HP</label>
                    <input type="text" name="no_hp" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
                </div>
                <div>
                    <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Status</label>
                    <select name="status" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; background:white;">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Email</label>
                <input type="email" name="email" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Foto (opsional)</label>
                <input type="file" name="foto" accept="image/*" style="font-size:12px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="document.getElementById('modalTambah').style.display='none'"
                    style="flex:1; padding:9px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer; font-size:13px; font-family:'Poppins',sans-serif;">Batal</button>
                <button type="submit" class="btn" style="flex:2; padding:9px;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:14px; padding:24px; width:100%; max-width:460px; margin:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h3 style="margin:0; font-size:16px; font-weight:600; color:#831843;">Edit Karyawan</h3>
            <button onclick="document.getElementById('modalEdit').style.display='none'"
                style="background:none; border:none; font-size:18px; cursor:pointer; color:#999;">✕</button>
        </div>
        <form method="POST" id="formEdit" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Nama Lengkap</label>
                <input type="text" name="nama" id="editNama" required style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Jabatan</label>
                <input type="text" name="jabatan" id="editJabatan" required style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px;">
                <div>
                    <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">No. HP</label>
                    <input type="text" name="no_hp" id="editNoHp" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
                </div>
                <div>
                    <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Status</label>
                    <select name="status" id="editStatus" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif; background:white;">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Email</label>
                <input type="email" name="email" id="editEmail" style="width:100%; padding:8px 10px; border:1px solid #e0c8d0; border-radius:8px; font-size:13px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:500; display:block; margin-bottom:4px;">Ganti Foto (opsional)</label>
                <input type="file" name="foto" accept="image/*" style="font-size:12px; font-family:'Poppins',sans-serif;">
            </div>
            <div style="display:flex; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEdit').style.display='none'"
                    style="flex:1; padding:9px; border:1px solid #ddd; border-radius:8px; background:white; cursor:pointer; font-size:13px; font-family:'Poppins',sans-serif;">Batal</button>
                <button type="submit" class="btn" style="flex:2; padding:9px;">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaModalEdit(id, nama, jabatan, no_hp, email, status) {
    document.getElementById('formEdit').action = '/karyawan/update/' + id;
    document.getElementById('editNama').value    = nama;
    document.getElementById('editJabatan').value = jabatan;
    document.getElementById('editNoHp').value    = no_hp;
    document.getElementById('editEmail').value   = email;
    document.getElementById('editStatus').value  = status;
    document.getElementById('modalEdit').style.display = 'flex';
}
</script>

@endsection