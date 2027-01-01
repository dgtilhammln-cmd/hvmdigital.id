@extends('layouts.admin')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#111813]">Profil Saya</h1>
            <p class="text-xs sm:text-sm text-[#64748b] mt-0.5">Atur nama, username, email, dan password akun Anda.</p>
        </div>
        @if(($user->role ?? session('admin_role')) === 'admin')
            <a href="{{ route('admin.users.index') }}" class="btn-secondary text-xs">
                Kelola Semua Akun &rarr;
            </a>
        @endif
    </div>

    <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-7 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
        <div class="flex items-center gap-4 pb-5 mb-5 border-b border-[#eff3ef]">
            <div class="w-14 h-14 rounded-2xl bg-[#111813] text-[#a3f728] font-extrabold text-xl flex items-center justify-center shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="font-bold text-[#111813] text-base truncate">{{ $user->name }}</div>
                <div class="text-xs text-[#64748b] truncate">{{ $user->email }}</div>
                <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full bg-[#eef9db] text-[#2f6f05] text-[10px] font-bold uppercase tracking-wide">
                    {{ $user->role === 'admin' ? 'Super Admin' : $user->role }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label" for="username">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" class="form-input" placeholder="Opsional">
                </div>
            </div>

            <div>
                <label class="form-label" for="email">Email Login</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
            </div>

            <div class="pt-3 border-t border-[#eff3ef]">
                <p class="text-xs font-bold text-[#111813] mb-3">Ganti Password (Opsional)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label" for="password">Password Baru</label>
                        <input id="password" type="password" name="password" class="form-input" placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Ulangi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" placeholder="Konfirmasi password">
                    </div>
                </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <span class="text-[11px] text-[#64748b]">Perubahan role &amp; hak akses halaman hanya dapat diatur oleh Super Admin.</span>
                <button type="submit" class="btn-primary">Simpan Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection
