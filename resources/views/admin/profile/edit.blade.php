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

    {{-- Notifikasi Push PWA & Akses Lokasi --}}
    <div class="bg-white border border-[#e9ede9] rounded-3xl p-5 sm:p-7 shadow-[0_10px_30px_-14px_rgba(17,24,19,0.07)] space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-[#111813]">Notifikasi Push PWA &amp; Lokasi</h2>
                <p class="text-xs text-[#64748b] mt-0.5">Terima notifikasi langsung di HP/desktop saat artikel dipublish dari draft atau ada lead baru masuk.</p>
            </div>
            <span id="hvm-notif-badge" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-[#f1f5f9] text-[#475569] shrink-0">Memeriksa...</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="p-3.5 rounded-2xl bg-[#f7faf6] border border-[#e8efe6] space-y-2">
                <div class="font-bold text-[#111813]">Push Notification</div>
                <div id="hvm-notif-desc" class="text-[#64748b]">Belum aktif di perangkat ini.</div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button type="button" id="hvm-btn-enable-push" class="btn-primary text-xs py-2 px-3.5">Aktifkan Notifikasi</button>
                    <button type="button" id="hvm-btn-test-push" class="btn-secondary text-xs py-2 px-3.5">Kirim Tes</button>
                </div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#f7faf6] border border-[#e8efe6] space-y-2">
                <div class="font-bold text-[#111813]">Akses Lokasi Perangkat</div>
                <div id="hvm-loc-desc" class="text-[#64748b]">Belum diizinkan.</div>
                <div class="pt-1">
                    <button type="button" id="hvm-btn-enable-loc" class="btn-secondary text-xs py-2 px-3.5">Izinkan Lokasi</button>
                </div>
            </div>
        </div>
        <p id="hvm-push-feedback" class="text-xs text-[#2f6f05] font-semibold hidden"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const badge = document.getElementById('hvm-notif-badge');
    const nDesc = document.getElementById('hvm-notif-desc');
    const lDesc = document.getElementById('hvm-loc-desc');
    const fb = document.getElementById('hvm-push-feedback');
    const showFb = (msg, isErr = false) => {
        if (!fb) return;
        fb.textContent = msg;
        fb.classList.remove('hidden', 'text-[#2f6f05]', 'text-red-600');
        fb.classList.add(isErr ? 'text-red-600' : 'text-[#2f6f05]');
    };
    const refresh = () => {
        if (!window.hvmPush) return;
        const st = window.hvmPush.getState();
        if (st.notif === 'granted') {
            badge.textContent = 'Aktif';
            badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-[#eef9db] text-[#2f6f05] shrink-0';
            nDesc.textContent = 'Terhubung. Artikel baru & leads masuk akan langsung masuk ke perangkat ini.';
        } else if (st.notif === 'denied') {
            badge.textContent = 'Diblokir';
            badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-red-50 text-red-600 shrink-0';
            nDesc.textContent = 'Izin diblokir browser. Buka pengaturan situs untuk mengizinkan kembali.';
        } else if (!st.supported) {
            badge.textContent = 'Tidak Didukung';
            badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-[#f1f5f9] text-[#475569] shrink-0';
            nDesc.textContent = 'Di iOS, tambahkan ke Layar Utama (Add to Home Screen) terlebih dahulu.';
        } else {
            badge.textContent = 'Belum Aktif';
            badge.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-amber-50 text-amber-700 shrink-0';
            nDesc.textContent = 'Klik tombol di bawah untuk mengaktifkan notifikasi real-time.';
        }
        lDesc.textContent = st.location === 'granted'
            ? 'Akses lokasi sudah diizinkan.'
            : st.location === 'denied'
                ? 'Akses lokasi ditolak di browser/HP.'
                : 'Belum diizinkan di perangkat ini.';
    };
    setTimeout(refresh, 250);

    document.getElementById('hvm-btn-enable-push')?.addEventListener('click', async () => {
        showFb('Meminta izin & menghubungkan push...');
        const res = await window.hvmPush.subscribe();
        showFb(res.ok ? 'Notifikasi push berhasil diaktifkan!' : (res.reason || 'Gagal mengaktifkan.'), !res.ok);
        refresh();
    });
    document.getElementById('hvm-btn-test-push')?.addEventListener('click', async () => {
        showFb('Mengirim notifikasi tes...');
        const res = await window.hvmPush.sendTest();
        showFb(res.ok ? 'Notifikasi tes terkirim! Cek layar HP/desktop Anda.' : 'Belum ada perangkat aktif. Klik Aktifkan Notifikasi dulu.', !res.ok);
    });
    document.getElementById('hvm-btn-enable-loc')?.addEventListener('click', async () => {
        const res = await window.hvmPush.requestLocation();
        showFb(res.ok ? 'Akses lokasi berhasil diizinkan.' : 'Akses lokasi tidak diberikan.', !res.ok);
        refresh();
    });
})();
</script>
@endpush
