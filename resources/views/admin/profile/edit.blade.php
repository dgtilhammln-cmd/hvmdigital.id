@extends('layouts.admin')
@section('title', 'Profil Saya')

@section('content')
@php
    $avatarUrl = $user->avatar ? get_image_url($user->avatar) : '';
@endphp
<div class="max-w-2xl space-y-5" x-data="{ preview: @js($avatarUrl), removeAvatar: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#111813]">Profil Saya</h1>
            <p class="text-xs sm:text-sm text-[#64748b] mt-0.5">Atur foto profil, nama, username, email, dan password akun Anda.</p>
        </div>
        @if(($user->role ?? session('admin_role')) === 'admin')
            <a href="{{ route('admin.users.index') }}" class="btn-secondary text-xs">
                Kelola Semua Akun &rarr;
            </a>
        @endif
    </div>

    <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-7 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)]">
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-5" autocomplete="off">
            @csrf
            @method('PUT')
            <input type="hidden" name="remove_avatar" :value="removeAvatar ? '1' : '0'">

            {{-- Avatar Picker --}}
            <div class="flex flex-wrap items-center gap-4 pb-5 border-b border-[#eff3ef]">
                <input id="avatar-file-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/*" class="hidden"
                       @change="const f = $event.target.files?.[0]; if (f) { preview = URL.createObjectURL(f); removeAvatar = false; }">

                <label for="avatar-file-input" class="relative w-20 h-20 rounded-2xl overflow-hidden bg-[#111813] text-[#a3f728] font-extrabold text-2xl flex items-center justify-center shrink-0 cursor-pointer border-2 border-[#e4eae4] hover:border-[#a3f728] transition">
                    <template x-if="preview">
                        <img :src="preview" alt="Foto Profil" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </template>
                </label>

                <div class="min-w-0 flex-1 space-y-1.5">
                    <div class="font-bold text-[#111813] text-base truncate">{{ $user->name }}</div>
                    <div class="text-xs text-[#64748b] truncate">{{ $user->email }}</div>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <label for="avatar-file-input" class="btn-secondary text-xs py-1.5 px-3.5 cursor-pointer">
                            Ganti Foto
                        </label>
                        <button type="button" x-show="preview" @click="preview = ''; removeAvatar = true; document.getElementById('avatar-file-input').value = '';"
                                class="text-xs font-semibold text-red-600 hover:underline px-2 py-1 cursor-pointer bg-transparent border-none">
                            Hapus Foto
                        </button>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#eef9db] text-[#2f6f05] text-[10px] font-bold uppercase tracking-wide">
                            {{ $user->role === 'admin' ? 'Super Admin' : $user->role }}
                        </span>
                    </div>
                    <p class="text-[11px] text-[#94a3b8]">JPG, PNG, atau WebP maks 5 MB (otomatis dikonversi ke WebP 400px).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label" for="username">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" class="form-input" placeholder="Opsional" autocomplete="off">
                </div>
            </div>

            <div>
                <label class="form-label" for="email">Email Login</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input" autocomplete="off">
            </div>

            <div class="pt-3 border-t border-[#eff3ef]">
                <p class="text-xs font-bold text-[#111813] mb-3">Ganti Password (Opsional)</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label" for="password">Password Baru</label>
                        <input id="password" type="password" name="password" class="form-input" placeholder="Min. 8 karakter" autocomplete="new-password">
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Ulangi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" placeholder="Konfirmasi password" autocomplete="new-password">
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
