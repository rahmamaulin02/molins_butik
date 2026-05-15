@extends('layout')

@section('content')

<div style="margin-bottom:20px;">
    <h2 style="font-size:22px; font-weight:600; color:#831843; margin:0;">Manajemen User 👥</h2>
    <p style="font-size:13px; color:#be185d; margin-top:4px;">Kelola semua akun pengguna</p>
</div>

@if(session('success'))
<div style="background:#e8f5e9; color:#2e7d32; padding:10px 16px; border-radius:8px; margin-bottom:14px; font-size:13px; border:1px solid #c8e6c9;">
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:#feecec; color:#c62828; padding:10px 16px; border-radius:8px; margin-bottom:14px; font-size:13px; border:1px solid #ffcdd2;">
    <i class="fa fa-times-circle"></i> {{ session('error') }}
</div>
@endif

{{-- Stat --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:18px;">
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Total User</div>
        <div style="font-size:22px; font-weight:600; color:#831843;">{{ $users->total() }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Admin</div>
        <div style="font-size:22px; font-weight:600; color:#ec4899;">{{ \App\Models\User::where('role','admin')->count() }}</div>
    </div>
    <div style="background:white; border-radius:10px; padding:14px 16px; border:1px solid #f5dde6;">
        <div style="font-size:11px; color:#999; margin-bottom:4px;">Pelanggan</div>
        <div style="font-size:22px; font-weight:600; color:#3b82f6;">{{ \App\Models\User::where('role','pelanggan')->count() }}</div>
    </div>
</div>

{{-- Tabel --}}
<div style="background:white; border-radius:12px; border:1px solid #f5dde6; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
        <thead>
            <tr style="background:#fce4ec;">
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">User</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Email</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Role</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Terdaftar</th>
                <th style="padding:11px 14px; text-align:left; font-size:11px; font-weight:600; color:#831843;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr style="border-top:1px solid #fce4ec;" onmouseover="this.style.background='#fff5f8'" onmouseout="this.style.background='white'">

                {{-- Avatar + Nama --}}
                <td style="padding:11px 14px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:36px; height:36px; border-radius:50%; background:#fce4ec; display:flex; align-items:center; justify-content:center; font-weight:600; color:#ec4899; font-size:14px; flex-shrink:0;">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <div style="font-weight:500;">{{ $u->name }}</div>
                    </div>
                </td>

                <td style="padding:11px 14px; color:#666;">{{ $u->email }}</td>

                {{-- Role Badge --}}
                <td style="padding:11px 14px;">
                    @php
                        $roleStyle = [
                            'owner'     => 'background:#fef9c3;color:#854d0e;',
                            'admin'     => 'background:#fce7f3;color:#9d174d;',
                            'pelanggan' => 'background:#eff6ff;color:#1e40af;',
                        ];
                    @endphp
                    <span style="{{ $roleStyle[$u->role] ?? '' }} padding:3px 10px; border-radius:20px; font-size:11px;">{{ ucfirst($u->role) }}</span>
                </td>

                <td style="padding:11px 14px; color:#999; font-size:11px;">{{ $u->created_at->format('d M Y') }}</td>

                {{-- Aksi --}}
                <td style="padding:11px 14px;">
                    @if($u->id !== Auth::id())
                    <div style="display:flex; align-items:center; gap:8px;">
                        <form method="POST" action="/owner/users/update-role/{{ $u->id }}" style="display:flex; gap:4px;">
                            @csrf
                            <select name="role" style="border:1px solid #e0c8d0; border-radius:6px; padding:4px 8px; font-size:11px; font-family:'Poppins',sans-serif;">
                                <option value="owner"     {{ $u->role=='owner'     ? 'selected':'' }}>Owner</option>
                                <option value="admin"     {{ $u->role=='admin'     ? 'selected':'' }}>Admin</option>
                                <option value="pelanggan" {{ $u->role=='pelanggan' ? 'selected':'' }}>Pelanggan</option>
                            </select>
                            <button type="submit" style="background:#ec4899; color:white; border:none; border-radius:6px; padding:4px 10px; font-size:11px; cursor:pointer; font-family:'Poppins',sans-serif;">Simpan</button>
                        </form>
                        <form method="POST" action="/owner/users/delete/{{ $u->id }}">
                            @csrf
                            <button type="submit" onclick="return confirm('Hapus user ini?')" style="background:none; border:none; color:#e24b4a; font-size:12px; cursor:pointer; text-decoration:underline; font-family:'Poppins',sans-serif;">Hapus</button>
                        </form>
                    </div>
                    @else
                    <span style="font-size:11px; color:#bbb;">Akun kamu</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="padding:12px 14px; border-top:1px solid #fce4ec; display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:12px; color:#999;">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} user</span>
        {{ $users->links() }}
    </div>
</div>

@endsection