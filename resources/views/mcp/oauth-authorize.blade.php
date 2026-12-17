<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Otorisasi Koneksi MCP | HVM Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function() {
            const t = localStorage.getItem('theme') || 'light';
            if (t === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Montserrat', sans-serif;" class="min-h-screen bg-gray-100 dark:bg-[#06120c] text-black dark:text-white flex items-center justify-center p-4 sm:p-6 antialiased">
    <div class="w-full max-w-md rounded-3xl overflow-hidden bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-[#9acb03]/20 shadow-2xl">
        {{-- Header: kontras tinggi putih di atas hijau emerald konsisten di Light & Dark --}}
        <div class="px-6 py-5 bg-gradient-to-r from-[#007a3b] via-[#009b4b] to-[#1aa843] dark:from-[#053d33] dark:to-[#0d6f56] text-white">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-widest text-white/85">HVM Digital MCP Server</p>
                    <h1 style="color:#ffffff;" class="text-lg sm:text-xl font-bold leading-snug mt-0.5 text-white">Konfirmasi Izin Akses</h1>
                </div>
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 backdrop-blur-sm flex items-center justify-center shrink-0 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-5">
            {{-- Info Client & Akun --}}
            <div class="p-4 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 space-y-2.5 text-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-black/60 dark:text-white/60 text-xs font-medium">Aplikasi Penghubung</span>
                    <span class="font-bold text-black dark:text-white text-right">{{ $client->name ?: 'MCP Client' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-black/60 dark:text-white/60 text-xs font-medium">Masuk Sebagai</span>
                    <span class="font-semibold text-black dark:text-white text-right">{{ $user->name }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-black/60 dark:text-white/60 text-xs font-medium">Role Akses</span>
                    @php
                        $roleBadge = match ($user->role) {
                            'admin'      => 'bg-[#009b4b]/15 text-[#007a3b] dark:bg-[#9acb03]/20 dark:text-[#9acb03]',
                            'copywriter' => 'bg-sky-500/15 text-sky-700 dark:text-sky-300',
                            'magang'     => 'bg-amber-500/15 text-amber-800 dark:text-amber-300',
                            default      => 'bg-red-500/15 text-red-700 dark:text-red-300',
                        };
                        $roleLabel = match ($user->role) {
                            'admin'      => 'Admin (Akses Penuh)',
                            'copywriter' => 'Copywriter (Artikel)',
                            'magang'     => 'Magang (Draft Saja)',
                            default      => 'Tidak Diizinkan',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $roleBadge }}">
                        {{ $roleLabel }}
                    </span>
                </div>
            </div>

            @if($user->isAdmin())
                {{-- Daftar Izin --}}
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-black/60 dark:text-white/60 mb-2.5">
                        Hak Akses yang Diberikan
                    </p>
                    <ul class="space-y-2 text-xs text-black/85 dark:text-gray-200 font-normal">
                        @if(count($scopes) > 0)
                            @foreach($scopes as $scope)
                                <li class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $scope->description ?: $scope->id }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-[#009b4b] dark:text-[#9acb03] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Membaca daftar artikel, kategori, layanan &amp; portofolio serta membuat/mengedit konten sesuai izin role Anda.</span>
                            </li>
                        @endif
                    </ul>

                    @if($user->isIntern())
                    <div class="mt-3 p-3 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-400/20 text-[11px] text-amber-900 dark:text-amber-200 leading-relaxed">
                        <strong>Batasan Role Magang:</strong> Artikel yang dibuat hanya dapat disimpan sebagai <strong>Draft</strong> dan tidak dapat mengubah artikel yang sudah dipublikasikan.
                    </div>
                    @endif
                </div>

                {{-- Tombol Approve / Deny --}}
                <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                    <form method="POST" action="{{ route('passport.authorizations.approve') }}" class="flex-1"
                          onsubmit="const b=this.querySelector('button');b.disabled=true;b.textContent='Memproses...';">
                        @csrf
                        <input type="hidden" name="state" value="{{ $request->state }}">
                        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                        <input type="hidden" name="auth_token" value="{{ $authToken }}">
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-[#007a3b] to-[#009b4b] dark:from-[#075749] dark:to-[#9acb03] dark:text-[#053d33] hover:opacity-95 transition-opacity shadow-md cursor-pointer">
                            Izinkan Akses
                        </button>
                    </form>

                    <form method="POST" action="{{ route('passport.authorizations.deny') }}" class="sm:w-32">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="state" value="{{ $request->state }}">
                        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                        <input type="hidden" name="auth_token" value="{{ $authToken }}">
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl font-semibold text-sm border border-gray-300 dark:border-white/15 text-black dark:text-white/85 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors cursor-pointer">
                            Tolak
                        </button>
                    </form>
                </div>
            @else
                <div class="p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-xs text-red-700 dark:text-red-300 leading-relaxed">
                    Akun <strong>{{ $user->email }}</strong> tidak memiliki akses Admin, Copywriter, atau Magang untuk menggunakan server MCP ini.
                </div>
                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    <a href="{{ route('admin.login', ['reauth' => 1]) }}"
                       class="flex-1 text-center py-2.5 px-4 rounded-xl font-semibold text-xs text-white bg-gradient-to-r from-[#007a3b] to-[#009b4b]">
                        Ganti Akun Admin
                    </a>
                    <form method="POST" action="{{ route('passport.authorizations.deny') }}" class="sm:w-28">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="state" value="{{ $request->state }}">
                        <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                        <input type="hidden" name="auth_token" value="{{ $authToken }}">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-semibold text-xs border border-gray-300 dark:border-white/15 text-black dark:text-white/80 cursor-pointer">
                            Batal
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
