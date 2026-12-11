<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - HVM Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Theme: default light; apply .dark only if explicitly chosen --}}
    <script>
        (function () {
            var t = localStorage.getItem('hvm-theme');
            if (t === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Montserrat', sans-serif; }
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 40px #f3f4f6 inset !important;
            -webkit-text-fill-color: #111827 !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        html.dark input:-webkit-autofill,
        html.dark input:-webkit-autofill:hover,
        html.dark input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 40px #12261a inset !important;
            -webkit-text-fill-color: #f9fafb !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 bg-gradient-to-br from-gray-200 via-gray-100 to-gray-200 dark:from-[#040e08] dark:via-[#061009] dark:to-[#0a1f12] text-gray-900 dark:text-white transition-colors duration-300">

    @php
        $heroVisual = \App\Models\HeroSlide::where('is_active', true)->orderBy('order')->value('image');
        $heroVisualUrl = $heroVisual ? get_image_url($heroVisual) : null;
    @endphp

    {{-- Main Centered Floating Card --}}
    <div class="w-full max-w-5xl rounded-[2rem] md:rounded-[2.5rem] p-4 sm:p-6 bg-white dark:bg-[#0c1d13] border border-white/80 dark:border-white/10 shadow-[0_30px_80px_rgba(0,0,0,0.09)] dark:shadow-[0_30px_80px_rgba(0,0,0,0.65)] transition-colors duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">

            {{-- KIRI: Panel Brand HVM Digital (Gradasi Home Light & Dark) --}}
            <div class="lg:col-span-6 relative rounded-[1.5rem] md:rounded-[2rem] overflow-hidden bg-gradient-to-br from-[#009b4b] via-[#1aa843] to-[#7de71e] dark:from-[#052917] dark:via-[#075749] dark:to-[#0e6b3d] text-white flex flex-col justify-between min-h-[190px] lg:min-h-[540px] shadow-[0_16px_40px_rgba(0,155,75,0.22)] dark:shadow-none">
                {{-- Subtle studio light / mesh accents --}}
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-white/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-white/15 dark:bg-[#9acb03]/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute inset-0 opacity-[0.07] pointer-events-none" style="background-image: linear-gradient(rgba(255,255,255,0.4) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.4) 1px, transparent 1px); background-size: 40px 40px;"></div>

                {{-- Copywriting Top --}}
                <div class="relative z-10 p-6 sm:p-9 lg:p-11 pb-5 lg:pb-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-[10px] font-semibold tracking-widest uppercase mb-4 lg:mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        Internal Admin Panel
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-[2.5rem] font-bold leading-[1.18] tracking-tight text-white">
                        Kelola bisnis<br>
                        digital dalam satu<br>
                        <span class="relative inline-block">
                            dashboard.
                            <svg class="absolute -bottom-1.5 left-0 w-full h-2.5 text-white/90" viewBox="0 0 180 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M2 9.5C48 2.5 130 1.5 178 8.5" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>

                    <p class="hidden sm:block text-white/90 text-xs sm:text-sm font-light leading-relaxed max-w-sm mt-4 lg:mt-5">
                        Kendalikan konten website, layanan, portofolio, artikel SEO, hingga data klien HVM Digital secara cepat dan terpusat.
                    </p>
                </div>

                {{-- Bottom Visual (Desktop/Tablet) --}}
                <div class="hidden lg:flex relative z-10 items-end justify-center px-6 pt-4">
                    @if($heroVisualUrl)
                        <img src="{{ $heroVisualUrl }}"
                             alt="Tim HVM Digital Admin"
                             class="max-h-[265px] w-auto object-contain object-bottom drop-shadow-[0_14px_28px_rgba(0,0,0,0.25)] pointer-events-none"
                             loading="eager">
                    @else
                        <div class="w-full max-w-xs pb-8 opacity-90">
                            <div class="bg-white/15 backdrop-blur-md border border-white/25 rounded-2xl p-5 shadow-lg">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-white/80"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-white/50"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-white/30"></span>
                                    </div>
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-white/80">HVM Analytics</span>
                                </div>
                                <div class="space-y-2.5">
                                    <div class="h-2.5 w-3/4 rounded-full bg-white/40"></div>
                                    <div class="h-2.5 w-1/2 rounded-full bg-white/25"></div>
                                    <div class="grid grid-cols-3 gap-2 pt-2">
                                        <div class="h-12 rounded-xl bg-white/20"></div>
                                        <div class="h-12 rounded-xl bg-white/30"></div>
                                        <div class="h-12 rounded-xl bg-white/20"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- KANAN: Form Login Internal Administrator --}}
            <div class="lg:col-span-6 relative flex flex-col justify-center px-2 sm:px-6 lg:px-8 py-4 sm:py-8">

                {{-- Theme Toggle (Top Right) --}}
                <button type="button"
                        onclick="toggleTheme()"
                        title="Ubah Tema Light / Dark"
                        aria-label="Ubah Tema Gelap Terang"
                        class="absolute top-0 right-0 sm:top-2 sm:right-2 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 dark:bg-white/10 dark:hover:bg-white/20 text-gray-700 dark:text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4 hidden dark:block" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.166 17.834a.75.75 0 00-1.06 1.06l1.59 1.591a.75.75 0 001.061-1.06l-1.59-1.591zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.166 6.166a.75.75 0 00-1.06 1.06l1.59 1.591a.75.75 0 001.061-1.06L6.166 6.166z"/></svg>
                    <svg class="w-4 h-4 block dark:hidden" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/></svg>
                </button>

                <div class="w-full max-w-sm mx-auto">
                    {{-- Brand Badge + Wordmark (Centered, matching reference) --}}
                    <div class="flex items-center justify-center gap-3 mb-7">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] flex items-center justify-center shadow-md shadow-[#009b4b]/25 dark:shadow-[#9acb03]/20 shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <span class="text-lg font-bold tracking-tight text-black dark:text-white">
                            HVM Digital
                        </span>
                    </div>

                    {{-- Welcome Heading --}}
                    <div class="text-center mb-7">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-black dark:text-white tracking-tight mb-1.5">
                            Welcome Back
                        </h2>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-white/60 font-normal">
                            Silakan login ke akun administrator internal
                        </p>
                    </div>

                    {{-- Alerts --}}
                    @if(session('success'))
                    <div class="bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/30 text-green-700 dark:text-green-300 text-xs sm:text-sm px-4 py-3 rounded-2xl mb-5 flex items-center gap-2.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-600 dark:text-red-300 text-xs sm:text-sm px-4 py-3 rounded-2xl mb-5 flex items-center gap-2.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-600 dark:text-red-300 text-xs sm:text-sm px-4 py-3 rounded-2xl mb-5 flex items-center gap-2.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium">{{ $errors->first() }}</span>
                    </div>
                    @endif

                    {{-- Login Form --}}
                    <form method="POST" action="{{ route('admin.login') }}" class="space-y-4" x-data="{ showPass: false }">
                        @csrf

                        {{-- Username --}}
                        <div>
                            <label for="admin-username" class="sr-only">Username</label>
                            <input id="admin-username"
                                   type="text"
                                   name="username"
                                   value="{{ old('username') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="Username"
                                   class="w-full rounded-2xl bg-gray-100/90 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 px-5 py-4 text-sm font-medium text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-2 focus:ring-[#009b4b]/15 dark:focus:ring-[#9acb03]/20 transition-all">
                        </div>

                        {{-- Password with Toggle --}}
                        <div class="relative">
                            <label for="admin-password" class="sr-only">Password</label>
                            <input id="admin-password"
                                   :type="showPass ? 'text' : 'password'"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Password"
                                   class="w-full rounded-2xl bg-gray-100/90 dark:bg-white/5 border border-gray-200/60 dark:border-white/10 pl-5 pr-12 py-4 text-sm font-medium text-black dark:text-white placeholder-gray-400 dark:placeholder-white/40 focus:outline-none focus:bg-white dark:focus:bg-[#102719] focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-2 focus:ring-[#009b4b]/15 dark:focus:ring-[#9acb03]/20 transition-all">
                            <button type="button"
                                    @click="showPass = !showPass"
                                    aria-label="Tampilkan atau sembunyikan password"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 dark:text-white/40 dark:hover:text-white/80 p-1 transition-colors cursor-pointer">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                                <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Subtle right-aligned link (matches reference "Forgot password?" placement) --}}
                        <div class="flex justify-end pb-1">
                            <a href="{{ route('home') }}"
                               class="text-xs font-medium text-gray-500 dark:text-white/50 hover:text-[#009b4b] dark:hover:text-[#9acb03] transition-colors">
                                Kembali ke Beranda &rarr;
                            </a>
                        </div>

                        {{-- Login CTA --}}
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-sm py-4 px-6 rounded-2xl shadow-[0_12px_28px_rgba(0,155,75,0.3)] dark:shadow-[0_12px_28px_rgba(154,203,3,0.25)] hover:scale-[1.01] hover:shadow-[0_16px_34px_rgba(0,155,75,0.4)] active:scale-[0.99] transition-all duration-200 cursor-pointer">
                            Login
                        </button>
                    </form>

                    {{-- Footer Notice (Internal Admin Only - No Google/FB OAuth) --}}
                    <div class="mt-7 pt-5 border-t border-gray-100 dark:border-white/10 text-center">
                        <p class="text-[11px] text-gray-400 dark:text-white/40 font-normal">
                            Akses khusus administrator internal &bull; &copy; {{ date('Y') }} HVM Digital
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
