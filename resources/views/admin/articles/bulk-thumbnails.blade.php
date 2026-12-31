@extends('layouts.admin')
@section('title', 'Upload Thumbnail Cepat')
@section('page-title', 'Upload Thumbnail Cepat')

@section('content')
<div x-data="bulkThumbApp()" class="space-y-5">
    {{-- Header + Mode Switch --}}
    <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-4 sm:p-5 flex flex-col gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-white font-semibold text-base sm:text-lg">Upload Massal Thumbnail Artikel</h2>
                <p class="text-white/45 text-xs mt-1">
                    Otomatis kompres ke <strong class="text-white/80">WebP + thumb 400px</strong> &amp; opsional OG Image. Dirancang nyaman dari HP maupun desktop.
                </p>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1.5 text-xs text-white/60 hover:text-white px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 transition self-start sm:self-auto">
                &larr; Daftar Artikel
            </a>
        </div>

        {{-- Mode Tabs --}}
        <div class="grid grid-cols-2 gap-2 bg-black/30 p-1.5 rounded-xl border border-white/5">
            <button type="button" @click="mode = 'attach'"
                    :class="mode === 'attach' ? 'bg-[#9acb03] text-[#05140c] font-semibold' : 'text-white/65 hover:text-white'"
                    class="py-2.5 px-3 rounded-lg text-xs sm:text-sm transition cursor-pointer">
                1. Pasang ke Artikel
            </button>
            <button type="button" @click="mode = 'batch'"
                    :class="mode === 'batch' ? 'bg-[#9acb03] text-[#05140c] font-semibold' : 'text-white/65 hover:text-white'"
                    class="py-2.5 px-3 rounded-lg text-xs sm:text-sm transition cursor-pointer">
                2. Batch &rarr; Copy URL (MCP)
            </button>
        </div>
    </div>

    {{-- MODE 1: Pasang Langsung ke Artikel --}}
    <div x-show="mode === 'attach'" x-transition class="space-y-4">
        {{-- Filter Chips --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.articles.bulk-thumbnails', ['filter' => 'missing']) }}"
               class="px-3.5 py-2 rounded-full text-xs font-medium transition border {{ $filter === 'missing' ? 'bg-[#9acb03]/15 border-[#9acb03]/50 text-[#9acb03]' : 'bg-white/5 border-white/10 text-white/60 hover:text-white' }}">
                Tanpa Thumbnail ({{ $stats['missing'] }})
            </a>
            <a href="{{ route('admin.articles.bulk-thumbnails', ['filter' => 'draft']) }}"
               class="px-3.5 py-2 rounded-full text-xs font-medium transition border {{ $filter === 'draft' ? 'bg-[#9acb03]/15 border-[#9acb03]/50 text-[#9acb03]' : 'bg-white/5 border-white/10 text-white/60 hover:text-white' }}">
                Semua Draft ({{ $stats['draft'] }})
            </a>
            <a href="{{ route('admin.articles.bulk-thumbnails', ['filter' => 'all']) }}"
               class="px-3.5 py-2 rounded-full text-xs font-medium transition border {{ $filter === 'all' ? 'bg-[#9acb03]/15 border-[#9acb03]/50 text-[#9acb03]' : 'bg-white/5 border-white/10 text-white/60 hover:text-white' }}">
                Semua Artikel ({{ $stats['total'] }})
            </a>
        </div>

        @if($articles->isEmpty())
            <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-10 text-center">
                <p class="text-white/70 text-sm font-medium">Mantap! Tidak ada artikel di filter ini.</p>
                <p class="text-white/35 text-xs mt-1">Semua artikel di daftar ini sudah memiliki thumbnail.</p>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @foreach($articles as $article)
                    @php
                        $thumbPreview = $article->featured_image_thumb
                            ? get_image_url($article->featured_image_thumb)
                            : ($article->featured_image ? get_image_url($article->featured_image) : '');
                    @endphp
                    <div x-data="thumbCard({
                            id: {{ $article->id }},
                            uploadUrl: @js(route('admin.articles.quick-thumbnail', $article->id)),
                            preview: @js($thumbPreview),
                            status: @js($article->status),
                            alt: @js($article->featured_image_alt ?? ''),
                            customName: @js(\Illuminate\Support\Str::limit($article->slug ?: \Illuminate\Support\Str::slug($article->title), 60, '')),
                        })"
                         class="bg-[#0d1f15] border rounded-2xl p-4 flex flex-col gap-3 transition"
                         :class="saved ? 'border-[#9acb03]/50' : 'border-white/5'">

                        {{-- Card Top --}}
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex items-center flex-wrap gap-1.5 mb-1">
                                    <span class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded bg-white/10 text-white/80">#{{ $article->id }}</span>
                                    <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full"
                                          :class="status === 'published' ? 'bg-green-500/15 text-green-400' : 'bg-yellow-500/15 text-yellow-400'"
                                          x-text="status === 'published' ? 'Published' : 'Draft'"></span>
                                    @if($article->articleCategory?->name || $article->category)
                                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-white/5 text-white/50">{{ $article->articleCategory?->name ?? $article->category }}</span>
                                    @endif
                                </div>
                                <h3 class="text-white text-sm font-medium leading-snug line-clamp-2">{{ $article->title }}</h3>
                            </div>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-[11px] text-white/40 hover:text-[#9acb03] shrink-0 underline">Edit</a>
                        </div>

                        {{-- Upload Tap Area + Preview --}}
                        <label class="relative block rounded-xl border border-dashed overflow-hidden cursor-pointer transition"
                               :class="preview ? 'border-white/15 bg-black/40' : 'border-[#9acb03]/40 bg-[#9acb03]/5 hover:bg-[#9acb03]/10'">
                            <input type="file" accept="image/jpeg,image/png,image/webp,image/*" class="hidden" @change="pickFile($event)">
                            <template x-if="preview">
                                <div class="relative aspect-video w-full">
                                    <img :src="preview" alt="Preview thumbnail" class="w-full h-full object-cover">
                                    <div class="absolute bottom-2 right-2 bg-black/75 text-white text-[11px] px-2.5 py-1 rounded-full">
                                        Tap untuk ganti
                                    </div>
                                </div>
                            </template>
                            <template x-if="!preview">
                                <div class="py-7 px-4 text-center">
                                    <p class="text-[#9acb03] text-xs font-semibold">Tap Pilih Gambar dari Galeri / File</p>
                                    <p class="text-white/40 text-[11px] mt-1">JPG, PNG, atau WebP (otomatis dikonversi ke WebP 1200px)</p>
                                </div>
                            </template>
                        </label>

                        {{-- Fields --}}
                        <div class="space-y-2.5">
                            <div>
                                <label class="block text-[11px] text-white/50 mb-1">Alt Text SEO (`featured_image_alt`)</label>
                                <input type="text" x-model="alt" placeholder="Contoh: Pemilik usaha meninjau laporan bisnis di laptop"
                                       class="w-full bg-black/35 border border-white/10 focus:border-[#9acb03]/60 rounded-xl px-3 py-2 text-xs text-white placeholder-white/25 outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] text-white/50 mb-1">Custom Name File (tanpa ekstensi)</label>
                                <input type="text" x-model="customName" placeholder="slug-seo-thumbnail"
                                       class="w-full bg-black/35 border border-white/10 focus:border-[#9acb03]/60 rounded-xl px-3 py-2 text-xs text-white/85 font-mono placeholder-white/25 outline-none">
                            </div>
                        </div>

                        {{-- Toggles + Save --}}
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <div class="flex flex-wrap items-center gap-3 text-xs text-white/75">
                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                    <input type="checkbox" x-model="setAsOg" class="accent-[#9acb03] w-4 h-4 rounded">
                                    <span>OG Image</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                    <input type="checkbox" x-model="publishNow" class="accent-[#9acb03] w-4 h-4 rounded">
                                    <span>Publish</span>
                                </label>
                            </div>

                            <button type="button" @click="upload()" :disabled="loading || !file"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed bg-gradient-to-r from-[#075749] to-[#9acb03] text-white">
                                <span x-show="!loading" x-text="saved ? 'Tersimpan ✓ (Update?)' : 'Upload & Simpan'"></span>
                                <span x-show="loading">Mengompres...</span>
                            </button>
                        </div>

                        <p x-show="feedback" x-text="feedback"
                           :class="hasError ? 'text-red-400' : 'text-[#9acb03]'"
                           class="text-xs"></p>
                    </div>
                @endforeach
            </div>

            @if($articles->hasPages())
                <div class="pt-2">{{ $articles->links() }}</div>
            @endif
        @endif
    </div>

    {{-- MODE 2: Batch Upload -> Copy Direct URLs for MCP --}}
    <div x-show="mode === 'batch'" x-transition class="space-y-4">
        <div class="bg-[#0d1f15] border border-white/5 rounded-2xl p-5 space-y-4">
            <label class="block rounded-2xl border-2 border-dashed border-[#9acb03]/40 bg-[#9acb03]/5 hover:bg-[#9acb03]/10 p-8 text-center cursor-pointer transition">
                <input type="file" multiple accept="image/jpeg,image/png,image/webp,image/*" class="hidden" @change="pickBatch($event)">
                <p class="text-[#9acb03] text-sm font-semibold">Tap Pilih Banyak Gambar Sekaligus (Maks 20 file)</p>
                <p class="text-white/45 text-xs mt-1">Semua gambar otomatis dikonversi ke WebP + thumb 400px dan menghasilkan direct URL siap copy ke MCP Gemini/Claude.</p>
            </label>

            <template x-if="batchFiles.length > 0">
                <div class="flex flex-wrap items-center justify-between gap-3 bg-black/30 rounded-xl px-4 py-3 border border-white/5">
                    <span class="text-xs text-white/80"><strong x-text="batchFiles.length"></strong> gambar dipilih siap diupload</span>
                    <button type="button" @click="uploadBatch()" :disabled="batchLoading"
                            class="px-4 py-2 rounded-xl bg-[#9acb03] text-[#05140c] font-semibold text-xs cursor-pointer disabled:opacity-50">
                        <span x-show="!batchLoading">Upload Semua Sekarang</span>
                        <span x-show="batchLoading">Sedang memproses...</span>
                    </button>
                </div>
            </template>

            <p x-show="batchError" x-text="batchError" class="text-xs text-red-400"></p>

            <template x-if="batchResults.length > 0">
                <div class="space-y-3 pt-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-white text-sm font-semibold">Hasil Direct URL (<span x-text="batchResults.length"></span> gambar WebP)</h3>
                        <button type="button" @click="copyAllUrls()"
                                class="px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-medium cursor-pointer"
                                x-text="copiedAll ? 'Semua Tersalin ✓' : 'Salin Semua URL'">
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(item, idx) in batchResults" :key="idx">
                            <div class="flex items-center gap-3 bg-black/35 border border-white/5 rounded-xl p-2.5">
                                <img :src="item.thumb_url" :alt="item.original" class="w-16 h-10 object-cover rounded-lg shrink-0 bg-black">
                                <div class="min-w-0 flex-1">
                                    <p class="text-white text-xs font-medium truncate" x-text="item.original"></p>
                                    <p class="text-[#9acb03] text-[11px] font-mono truncate" x-text="item.full_url"></p>
                                </div>
                                <button type="button" @click="copySingle(item.full_url)"
                                        class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] shrink-0 cursor-pointer">
                                    Salin
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bulkThumbApp() {
    return {
        mode: 'attach',
        batchFiles: [],
        batchLoading: false,
        batchError: '',
        batchResults: [],
        copiedAll: false,
        pickBatch(e) {
            this.batchFiles = Array.from(e.target.files || []).slice(0, 20);
            this.batchError = '';
        },
        async uploadBatch() {
            if (!this.batchFiles.length) return;
            this.batchLoading = true;
            this.batchError = '';
            const fd = new FormData();
            this.batchFiles.forEach(f => fd.append('images[]', f));
            try {
                const res = await fetch(@js(route('admin.articles.bulk-thumbnails.batch')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Upload batch gagal.');
                }
                this.batchResults = [...data.items, ...this.batchResults];
                this.batchFiles = [];
            } catch (err) {
                this.batchError = err.message || 'Terjadi kesalahan saat upload.';
            } finally {
                this.batchLoading = false;
            }
        },
        copyAllUrls() {
            const text = this.batchResults.map(i => i.full_url).join('\n');
            navigator.clipboard?.writeText(text).then(() => {
                this.copiedAll = true;
                setTimeout(() => this.copiedAll = false, 1800);
            });
        },
        copySingle(url) {
            navigator.clipboard?.writeText(url);
        }
    };
}

function thumbCard(cfg) {
    return {
        id: cfg.id,
        uploadUrl: cfg.uploadUrl,
        preview: cfg.preview || '',
        status: cfg.status || 'draft',
        alt: cfg.alt || '',
        customName: cfg.customName || '',
        setAsOg: true,
        publishNow: false,
        file: null,
        loading: false,
        saved: false,
        feedback: '',
        hasError: false,
        pickFile(e) {
            const f = e.target.files?.[0];
            if (!f) return;
            this.file = f;
            this.preview = URL.createObjectURL(f);
            this.feedback = '';
            this.hasError = false;
        },
        async upload() {
            if (!this.file) return;
            this.loading = true;
            this.feedback = '';
            this.hasError = false;

            const fd = new FormData();
            fd.append('image', this.file);
            fd.append('featured_image_alt', this.alt);
            fd.append('custom_name', this.customName);
            fd.append('set_as_og', this.setAsOg ? '1' : '0');
            fd.append('publish_now', this.publishNow ? '1' : '0');

            try {
                const res = await fetch(this.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan thumbnail.');
                }
                this.preview = data.thumb_url || data.image_url;
                this.status = data.status;
                this.saved = true;
                this.file = null;
                this.feedback = data.message + ' (' + data.size_kb + ' KB)';
            } catch (err) {
                this.hasError = true;
                this.feedback = err.message || 'Terjadi kesalahan saat upload.';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
@endsection
