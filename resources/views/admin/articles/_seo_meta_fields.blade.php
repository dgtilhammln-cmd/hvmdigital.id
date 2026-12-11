@php
    $metaTitleVal = old('meta_title', isset($article) ? $article->getRawOriginal('meta_title') : '');
    $metaDescVal  = old('meta_description', isset($article) ? $article->getRawOriginal('meta_description') : '');
    $metaKwVal    = old('meta_keywords', isset($article) ? $article->meta_keywords : '');
@endphp

<div>
    <div class="flex items-center justify-between gap-2 mb-2">
        <label for="meta-title-input" class="block text-white/70 text-sm font-medium">
            Meta Title <span class="text-white/40 text-xs font-normal">(Idealnya 50-60 karakter, maks 60)</span>
        </label>
        <span id="meta-title-counter" class="text-xs font-medium text-white/50 tabular-nums">0 / 60</span>
    </div>
    <input type="text" name="meta_title" id="meta-title-input" value="{{ $metaTitleVal }}" maxlength="60"
           class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-4 py-3 rounded-xl focus:outline-none focus:border-[#9acb03]/50 transition-all"
           placeholder="Kosongkan untuk otomatis menggunakan Judul">
    <p id="meta-title-hint" class="text-[11px] text-white/40 mt-1.5">Idealnya 50-60 karakter. Lebih dari 60 karakter dikunci agar tidak terpotong di Google.</p>
</div>

<div>
    <div class="flex items-center justify-between gap-2 mb-2">
        <label for="meta-desc-input" class="block text-white/70 text-sm font-medium">
            Meta Description <span class="text-white/40 text-xs font-normal">(Idealnya 120-160 karakter, maks 160)</span>
        </label>
        <span id="meta-desc-counter" class="text-xs font-medium text-white/50 tabular-nums">0 / 160</span>
    </div>
    <textarea name="meta_description" id="meta-desc-input" rows="3" maxlength="160"
              class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-4 py-3 rounded-xl focus:outline-none focus:border-[#9acb03]/50 transition-all resize-none"
              placeholder="Kosongkan untuk otomatis menggunakan Excerpt">{{ $metaDescVal }}</textarea>
    <p id="meta-desc-hint" class="text-[11px] text-white/40 mt-1.5">Idealnya 120-160 karakter. Lebih dari 160 karakter dikunci agar tampil utuh di hasil pencarian.</p>
</div>

<div>
    <label for="meta-keywords-input" class="block text-white/70 text-sm font-medium mb-2">Meta Keywords</label>
    <input type="text" name="meta_keywords" id="meta-keywords-input" value="{{ $metaKwVal }}"
           class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-4 py-3 rounded-xl focus:outline-none focus:border-[#9acb03]/50 transition-all"
           placeholder="keyword1, keyword2, keyword3">
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const configs = [
        {
            inputId: 'meta-title-input',
            counterId: 'meta-title-counter',
            hintId: 'meta-title-hint',
            minIdeal: 50,
            max: 60,
            emptyHint: 'Idealnya 50-60 karakter (kosong = otomatis pakai Judul).'
        },
        {
            inputId: 'meta-desc-input',
            counterId: 'meta-desc-counter',
            hintId: 'meta-desc-hint',
            minIdeal: 120,
            max: 160,
            emptyHint: 'Idealnya 120-160 karakter (kosong = otomatis pakai Excerpt).'
        }
    ];

    configs.forEach(function (cfg) {
        const input = document.getElementById(cfg.inputId);
        const counter = document.getElementById(cfg.counterId);
        const hint = document.getElementById(cfg.hintId);
        if (!input || !counter || !hint) return;

        function syncLimit() {
            const chars = Array.from(input.value);
            if (chars.length > cfg.max) {
                input.value = chars.slice(0, cfg.max).join('');
            }
            const len = Array.from(input.value).length;
            counter.textContent = len + ' / ' + cfg.max;

            if (len === 0) {
                counter.className = 'text-xs font-medium text-white/50 tabular-nums';
                hint.className = 'text-[11px] text-white/40 mt-1.5';
                hint.textContent = cfg.emptyHint;
            } else if (len < cfg.minIdeal) {
                counter.className = 'text-xs font-semibold text-amber-400 tabular-nums';
                hint.className = 'text-[11px] text-amber-400/90 mt-1.5';
                hint.textContent = 'Tambah ' + (cfg.minIdeal - len) + ' karakter lagi untuk mencapai rentang ideal (' + cfg.minIdeal + '-' + cfg.max + ' karakter).';
            } else if (len < cfg.max) {
                counter.className = 'text-xs font-semibold text-[#9acb03] tabular-nums';
                hint.className = 'text-[11px] text-[#9acb03] mt-1.5';
                hint.textContent = 'Panjang ideal (' + cfg.minIdeal + '-' + cfg.max + ' karakter). Sisa ' + (cfg.max - len) + ' karakter.';
            } else {
                counter.className = 'text-xs font-semibold text-[#9acb03] tabular-nums';
                hint.className = 'text-[11px] text-amber-300 mt-1.5';
                hint.textContent = 'Batas maksimum ' + cfg.max + ' karakter tercapai (ideal ' + cfg.minIdeal + '-' + cfg.max + ' karakter).';
            }
        }

        input.addEventListener('input', syncLimit);
        input.addEventListener('keydown', function (e) {
            const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End', 'Tab'];
            if (e.ctrlKey || e.metaKey || e.altKey || allowedKeys.includes(e.key)) return;
            const hasSelection = input.selectionEnd > input.selectionStart;
            if (!hasSelection && Array.from(input.value).length >= cfg.max) {
                e.preventDefault();
            }
        });
        syncLimit();
    });
});
</script>
