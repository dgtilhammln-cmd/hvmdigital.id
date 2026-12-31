<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Panduan Style Thumbnail &amp; Gambar Artikel | HVM Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#050505] text-white antialiased min-h-screen">
    @php
        $refRel = ltrim((string) config('thumbnail.reference_image', 'images/thumbnail-reference.jpg'), '/');
        $refUrl = asset($refRel);
        $samplePrompt = <<<'PROMPT'
Edit the attached reference thumbnail image strictly while keeping the EXACT same layout, vibrant green curved arc on the left (~40% width) with the subtle dark vertical accent bar and bottom-left triangle accents, the white "HVM Digital" logo on the top-right, and the green rounded pill button "Baca Selengkapnya →" on the bottom-right.

Replace ONLY these three elements:
1. Main bold white headline inside the green arc: "{HEADLINE}"
2. Smaller white subtitle right below the headline: "{SUBTITLE}"
3. Right-side candid realistic photograph of an Indonesian business person/team in a natural office setting: "{ADEGAN_ORANG}"

Output aspect ratio 16:9 (1200x675). Sharp, crisp Indonesian text with zero typos, natural skin tones, clean lighting, professional agency editorial look. Do not move or redraw the logo, green curve, or CTA pill.
PROMPT;
        $inlinePrompt = <<<'PROMPT'
Create a clean editorial photograph or minimalist visual illustration for an Indonesian business article about "{TOPIK_ARTIKEL}".
Style: natural modern Indonesian office/business context, clean lighting, subtle emerald green (#17A34A) accent, high contrast, sharp focus, aspect ratio 16:9.
Strict rules: NO text, NO letters, NO watermark, NO random logos.
PROMPT;
    @endphp

    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-14 space-y-10">
        {{-- Header --}}
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-white/10 pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-400">HVM Digital Editorial Brief</p>
                <h1 class="text-2xl sm:text-3xl font-bold mt-1">Panduan Style Thumbnail &amp; Gambar Artikel</h1>
                <p class="text-sm text-white/65 mt-2 max-w-2xl">
                    Satu link referensi resmi untuk Gemini (Nano Banana), Claude, desainer, dan tim konten agar seluruh thumbnail dan ilustrasi artikel HVM Digital selalu konsisten.
                </p>
            </div>
            <a href="{{ $refUrl }}" target="_blank" rel="noopener noreferrer" download="hvm-thumbnail-reference.jpg"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 hover:bg-emerald-400 text-black font-semibold text-sm px-5 py-2.5 transition shrink-0">
                Download Referensi
            </a>
        </header>

        {{-- Master Reference Image --}}
        <section class="space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <h2 class="text-lg font-semibold">1. Master Template Referensi (Wajib Dipertahankan)</h2>
                <span class="text-xs text-white/50 font-mono">1200 x 675 px (16:9) | WebP otomatis</span>
            </div>
            <div class="rounded-2xl overflow-hidden border border-white/15 bg-black shadow-2xl">
                <img src="{{ $refUrl }}" alt="Contoh master template thumbnail artikel HVM Digital"
                     class="w-full h-auto block" width="1200" height="675">
            </div>
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="text-white/50">URL Referensi Langsung:</span>
                <code class="px-2.5 py-1 rounded bg-white/5 border border-white/10 text-emerald-300 break-all">{{ $refUrl }}</code>
                <button type="button" onclick="copyText(@js($refUrl), this)"
                        class="px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer">
                    Salin URL
                </button>
            </div>
        </section>

        {{-- Visual Rules Grid --}}
        <section class="grid sm:grid-cols-2 gap-4">
            <div class="rounded-xl border border-white/10 bg-[#0d0d0d] p-5 space-y-2">
                <h3 class="font-semibold text-emerald-400 text-sm uppercase tracking-wide">Yang Tidak Boleh Berubah</h3>
                <ul class="text-sm text-white/75 space-y-1.5 list-disc list-inside">
                    <li>Lengkung hijau solid di sisi kiri (sekitar 40% lebar gambar) + aksen segitiga halus kiri bawah.</li>
                    <li>Garis aksen vertikal tipis gelap di sebelah kiri baris pertama headline.</li>
                    <li>Logo putih <strong class="text-white">HVM Digital</strong> di pojok kanan atas.</li>
                    <li>Tombol pill hijau <strong class="text-white">Baca Selengkapnya →</strong> di pojok kanan bawah.</li>
                    <li>Rasio gambar <strong class="text-white">16:9 (1200x675 px)</strong>.</li>
                </ul>
            </div>
            <div class="rounded-xl border border-white/10 bg-[#0d0d0d] p-5 space-y-2">
                <h3 class="font-semibold text-emerald-400 text-sm uppercase tracking-wide">Yang Wajib Diganti Tiap Artikel</h3>
                <ul class="text-sm text-white/75 space-y-1.5 list-disc list-inside">
                    <li><strong class="text-white">Headline utama:</strong> pendek, tajam, 3-6 kata (maks 45 karakter), bukan judul SEO panjang.</li>
                    <li><strong class="text-white">Subtitle (opsional):</strong> 1 kalimat lanjutan pendek (maks 55 karakter).</li>
                    <li><strong class="text-white">Foto orang/adegan kanan:</strong> konteks Indonesia natural sesuai topik artikel (ekspresi relevan, tidak terlalu ramai).</li>
                </ul>
            </div>
        </section>

        {{-- Alt Text & Filename Rules --}}
        <section class="rounded-xl border border-white/10 bg-[#0d0d0d] p-5 space-y-3">
            <h2 class="text-lg font-semibold">2. Aturan Alt Text &amp; Custom Name (SEO)</h2>
            <div class="grid sm:grid-cols-2 gap-4 text-sm text-white/75">
                <div>
                    <p class="font-semibold text-white mb-1">Alt Text (`featured_image_alt`)</p>
                    <p>Gunakan format sentence case: <span class="text-emerald-300">[siapa/objek terlihat] + [sedang melakukan apa] + [konteks artikel]</span>.</p>
                    <p class="text-xs text-white/50 mt-2">Contoh: <em>Admin toko online kewalahan membalas chat pelanggan di smartphone dan laptop untuk panduan otomasi WhatsApp.</em></p>
                </div>
                <div>
                    <p class="font-semibold text-white mb-1">Custom Name File (`custom_name`)</p>
                    <p>Gunakan kebab-case singkat tanpa spasi atau ekstensi (sistem otomatis menambah hash unik &amp; mengubah ke <code class="text-emerald-300">.webp</code> + <code class="text-emerald-300">thumb_</code> 400px).</p>
                    <p class="text-xs text-white/50 mt-2">Contoh: <code>admin-kewalahan-balas-chat-whatsapp</code></p>
                </div>
            </div>
        </section>

        {{-- Ready-to-Copy Prompt for Featured Thumbnail --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-semibold">3. Brief Prompt Gemini (Nano Banana) untuk Thumbnail</h2>
                <button type="button" onclick="copyText(document.getElementById('featured-prompt').innerText, this)"
                        class="px-3.5 py-1.5 rounded-full bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/40 text-emerald-300 text-xs font-medium cursor-pointer transition">
                    Salin Prompt
                </button>
            </div>
            <pre id="featured-prompt" class="rounded-xl border border-white/10 bg-[#0d0d0d] p-4 text-xs sm:text-sm text-white/80 whitespace-pre-wrap leading-relaxed font-mono">{{ $samplePrompt }}</pre>
        </section>

        {{-- Inline Body Article Images --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-semibold">4. Brief Gambar Body Artikel (Inline)</h2>
                <button type="button" onclick="copyText(document.getElementById('inline-prompt').innerText, this)"
                        class="px-3.5 py-1.5 rounded-full bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/40 text-emerald-300 text-xs font-medium cursor-pointer transition">
                    Salin Prompt
                </button>
            </div>
            <p class="text-sm text-white/70">
                Untuk gambar di dalam isi artikel, gunakan rasio 16:9 atau 4:3 <strong class="text-white">tanpa template lengkung hijau</strong> dan <strong class="text-white">tanpa teks di dalam gambar</strong>. Upload melalui tool MCP <code class="text-emerald-300">upload_article_image</code> (<code class="text-white/80">purpose="inline"</code>) atau generate langsung lewat <code class="text-emerald-300">generate_article_thumbnail</code> (<code class="text-white/80">purpose="inline"</code>).
            </p>
            <pre id="inline-prompt" class="rounded-xl border border-white/10 bg-[#0d0d0d] p-4 text-xs sm:text-sm text-white/80 whitespace-pre-wrap leading-relaxed font-mono">{{ $inlinePrompt }}</pre>
        </section>

        {{-- MCP Quick Reference --}}
        <section class="rounded-xl border border-emerald-500/25 bg-emerald-950/20 p-5 space-y-2 text-sm text-white/80">
            <h2 class="text-base font-semibold text-emerald-300">5. Ringkasan Tool MCP HVM Digital Blog Server</h2>
            <ul class="space-y-1.5 list-disc list-inside">
                <li><code class="text-emerald-300">generate_article_thumbnail</code>: generate thumbnail artikel (atau gambar body dengan <code class="text-white">purpose="inline"</code>) lewat Gemini (Nano Banana) + gambar master di atas, otomatis kompres WebP &amp; <code class="text-white">thumb_</code> 400px, pasang <code class="text-white">featured_image_alt</code>, dan mendukung <code class="text-white">custom_name</code>.</li>
                <li><code class="text-emerald-300">upload_article_image</code>: import gambar jadi dari URL atau base64 untuk <code class="text-white">purpose="featured"</code>, <code class="text-white">"inline"</code>, atau <code class="text-white">"og"</code> lengkap dengan <code class="text-white">alt</code>, <code class="text-white">caption</code>, dan <code class="text-white">filename</code> (custom name).</li>
            </ul>
        </section>

        <footer class="text-xs text-white/40 pt-4 border-t border-white/10 text-center">
            HVM Digital | hvm-digital.id | Panduan internal pembuatan thumbnail dan ilustrasi artikel
        </footer>
    </div>

    <script>
        function copyText(text, btn) {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(text).then(() => {
                const orig = btn.innerText;
                btn.innerText = 'Tersalin!';
                setTimeout(() => { btn.innerText = orig; }, 1600);
            });
        }
    </script>
</body>
</html>
