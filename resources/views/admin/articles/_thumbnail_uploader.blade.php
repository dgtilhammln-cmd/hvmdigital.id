<div>
    <label class="block text-white/70 text-sm font-medium mb-4">Thumbnail (Featured Image)</label>

    @if(!empty($article?->featured_image))
    <div class="mb-4 relative group inline-block">
        <img src="{{ get_image_url($article->featured_image_thumb ?? $article->featured_image) }}" alt="{{ $article->featured_image_alt ?: 'Featured' }}" class="max-w-2xl w-full rounded-xl border border-white/10">
        <div class="absolute top-4 left-4 bg-black/80 backdrop-blur-sm px-3 py-1.5 rounded-lg text-xs font-mono text-white/70 border border-white/10">
            {{ basename($article->featured_image) }}
        </div>
    </div>
    @endif

    <div id="featured-dropzone"
         class="border-2 border-dashed border-white/15 bg-white/5/50 rounded-xl p-8 text-center hover:border-[#9acb03]/60 transition-all cursor-pointer select-none"
         onclick="document.getElementById('featured-img-input').click()">
        <input type="file" name="featured_image" id="featured-img-input" accept="image/*" class="hidden" onchange="previewFeaturedImage(this)">
        <div class="text-white/50 pointer-events-none">
            <svg class="w-9 h-9 mx-auto mb-2.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p id="featured-dropzone-text" class="text-sm font-medium text-white/75">Seret &amp; lepas foto ke sini, atau klik untuk upload gambar baru</p>
            <p class="text-[11px] mt-1 uppercase tracking-wider text-white/40">Format: JPG, PNG, WEBP (Otomatis dikompresi ke WebP)</p>
        </div>
        <div id="featured-file-badge" class="hidden mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#9acb03]/15 border border-[#9acb03]/35 text-[#9acb03] text-xs font-medium pointer-events-none"></div>
    </div>

    <div id="featured-preview" class="hidden mt-4">
        <img id="featured-preview-img" src="" alt="Preview Thumbnail" class="max-w-2xl w-full rounded-xl border border-white/10">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('featured-dropzone');
    const fileInput = document.getElementById('featured-img-input');
    const badge = document.getElementById('featured-file-badge');
    const labelText = document.getElementById('featured-dropzone-text');
    if (!dropzone || !fileInput) return;

    function applyFeaturedFile(file) {
        if (!file || !file.type.startsWith('image/')) {
            if (labelText) labelText.textContent = 'File bukan gambar valid (wajib JPG, PNG, atau WEBP).';
            return;
        }
        try {
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
        } catch (err) {}

        if (badge) {
            const kb = Math.max(1, Math.round(file.size / 1024));
            badge.textContent = file.name + ' (' + kb + ' KB) siap diupload';
            badge.classList.remove('hidden');
        }
        if (typeof previewFeaturedImage === 'function') {
            previewFeaturedImage(fileInput);
        }
    }

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-[#9acb03]', 'bg-[#9acb03]/10');
        });
    });

    ['dragleave', 'dragend'].forEach(evt => {
        dropzone.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-[#9acb03]', 'bg-[#9acb03]/10');
        });
    });

    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove('border-[#9acb03]', 'bg-[#9acb03]/10');
        const files = e.dataTransfer?.files;
        if (files && files.length > 0) {
            applyFeaturedFile(files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const f = this.files[0];
            if (badge) {
                const kb = Math.max(1, Math.round(f.size / 1024));
                badge.textContent = f.name + ' (' + kb + ' KB) siap diupload';
                badge.classList.remove('hidden');
            }
        }
    });
});
</script>
