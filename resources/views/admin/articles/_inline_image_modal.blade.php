{{-- Modal & Toolbar Interaktif Gambar Body Artikel (Resize, Gambar Sejajar Samping, Alt Text & Link Opsional) --}}
<style>
.ql-editor img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: box-shadow 0.15s ease;
}
.ql-editor img.hvm-img-selected {
    outline: 2px solid #009b4b;
    outline-offset: 2px;
    box-shadow: 0 0 0 4px rgba(154, 203, 3, 0.25);
}
</style>

{{-- Modal Upload / Edit / Crop Gambar --}}
<div id="inline-image-modal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/75 backdrop-blur-sm p-3 sm:p-4"
     role="dialog" aria-modal="true" aria-labelledby="inline-img-modal-title">
    <div class="w-full max-w-2xl max-h-[92vh] flex flex-col rounded-2xl bg-[#0d1f15] border border-white/15 shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-white/10 shrink-0">
            <div>
                <h3 id="inline-img-modal-title" class="text-white font-semibold text-base">Sisipkan Gambar Artikel</h3>
                <p class="text-white/50 text-xs mt-0.5">Mendukung drag &amp; drop, crop (Bebas / 16:9 / 4:3 / Kotak 1:1), dan auto-konversi ke WebP.</p>
            </div>
            <button type="button" onclick="closeInlineImageModal()" aria-label="Tutup modal gambar"
                    class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 text-white/70 hover:text-white flex items-center justify-center transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1">
            <div>
                <label for="inline-img-file" class="block text-white/80 text-xs font-medium mb-1.5">
                    Seret &amp; Lepas atau Pilih File Gambar (JPG/PNG/WebP, maks 5MB)
                </label>
                <div id="inline-img-dropzone"
                     onclick="document.getElementById('inline-img-file').click()"
                     class="border-2 border-dashed border-white/15 bg-white/5 rounded-xl p-4 text-center hover:border-[#9acb03]/60 transition-all cursor-pointer">
                    <input type="file" id="inline-img-file" accept="image/*" class="hidden">
                    <p id="inline-img-drop-label" class="text-xs text-white/70">Seret foto ke sini, paste (Ctrl+V), atau klik untuk memilih file</p>
                </div>
            </div>

            {{-- Interactive Image Cropper Section --}}
            <div id="inline-crop-section" class="hidden rounded-xl border border-white/15 bg-black/35 p-3.5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-white/85">Potong Gambar (Crop)</span>
                    <div class="flex flex-wrap items-center gap-1.5" id="inline-crop-ratio-btns">
                        <button type="button" data-crop-ratio="none" onclick="setInlineCropRatio('none')" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors">Asli</button>
                        <button type="button" data-crop-ratio="free" onclick="setInlineCropRatio('free')" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors">Bebas</button>
                        <button type="button" data-crop-ratio="16:9" onclick="setInlineCropRatio('16:9')" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors">16:9 Landscape</button>
                        <button type="button" data-crop-ratio="4:3" onclick="setInlineCropRatio('4:3')" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors">4:3</button>
                        <button type="button" data-crop-ratio="1:1" onclick="setInlineCropRatio('1:1')" class="crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors">1:1 Kotak</button>
                    </div>
                </div>

                <div class="flex justify-center bg-black/50 rounded-lg p-2 overflow-hidden">
                    <div id="inline-crop-stage" class="relative inline-block select-none touch-none max-w-full">
                        <img id="inline-crop-img" src="" alt="Crop preview" crossorigin="anonymous"
                             class="block max-h-[260px] w-auto max-w-full rounded pointer-events-none select-none">
                        <div id="inline-crop-rect"
                             class="hidden absolute border-2 border-[#9acb03] cursor-move shadow-[0_0_0_9999px_rgba(0,0,0,0.58)]">
                            <span class="absolute inset-x-0 top-1/3 h-px bg-white/30 pointer-events-none"></span>
                            <span class="absolute inset-x-0 top-2/3 h-px bg-white/30 pointer-events-none"></span>
                            <span class="absolute inset-y-0 left-1/3 w-px bg-white/30 pointer-events-none"></span>
                            <span class="absolute inset-y-0 left-2/3 w-px bg-white/30 pointer-events-none"></span>
                            <span data-handle="nw" class="absolute -top-1.5 -left-1.5 w-3.5 h-3.5 rounded-sm bg-[#9acb03] border border-[#053d33] cursor-nwse-resize"></span>
                            <span data-handle="ne" class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 rounded-sm bg-[#9acb03] border border-[#053d33] cursor-nesw-resize"></span>
                            <span data-handle="sw" class="absolute -bottom-1.5 -left-1.5 w-3.5 h-3.5 rounded-sm bg-[#9acb03] border border-[#053d33] cursor-nesw-resize"></span>
                            <span data-handle="se" class="absolute -bottom-1.5 -right-1.5 w-3.5 h-3.5 rounded-sm bg-[#9acb03] border border-[#053d33] cursor-nwse-resize"></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between text-[11px] text-white/55">
                    <span id="inline-crop-hint">Pilih mode crop di atas untuk memotong gambar.</span>
                    <span id="inline-crop-dims" class="tabular-nums font-mono text-[#9acb03]"></span>
                </div>
            </div>

            <div class="relative flex items-center justify-center">
                <div class="border-t border-white/10 w-full"></div>
                <span class="px-3 text-[11px] uppercase tracking-wider text-white/40 bg-[#0d1f15]">atau URL</span>
                <div class="border-t border-white/10 w-full"></div>
            </div>

            <div>
                <label for="inline-img-url" class="block text-white/80 text-xs font-medium mb-1.5">
                    URL Gambar Langsung (opsional jika sudah upload file di atas)
                </label>
                <input type="url" id="inline-img-url" placeholder="https://hvm-digital.id/storage/..."
                       class="w-full bg-white/5 border border-white/10 text-white text-sm font-light px-4 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/60">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="inline-img-width" class="block text-white/80 text-xs font-medium mb-1.5">
                        Ukuran / Posisi Awal
                    </label>
                    <select id="inline-img-width"
                            class="cms-input w-full text-xs font-light px-3 py-2.5 rounded-xl">
                        <option value="100%">100% (Lebar Penuh)</option>
                        <option value="75%">75% (Besar)</option>
                        <option value="48%">48% (Bisa 2 Gambar Sejajar)</option>
                        <option value="32%">32% (Bisa 3 Gambar Sejajar)</option>
                    </select>
                </div>
                <div>
                    <label for="inline-img-link" class="block text-white/80 text-xs font-medium mb-1.5">
                        Link Klik Gambar (Opsional)
                    </label>
                    <input type="url" id="inline-img-link"
                           placeholder="https://hvm-digital.id/kontak"
                           class="w-full bg-white/5 border border-white/10 text-white text-xs font-light px-3 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/60">
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <label for="inline-img-alt" class="block text-white/80 text-xs font-medium">
                        Alt Text (SEO &amp; Caption Gambar) <span class="text-red-400">*</span>
                    </label>
                    <button type="button" onclick="fillInlineAltFromTitle()"
                            class="text-[11px] text-[#9acb03] hover:underline">
                        Ambil dari Judul Artikel
                    </button>
                </div>
                <input type="text" id="inline-img-alt" maxlength="255"
                       placeholder="Contoh: Banner Konsultasi Pembuatan Website HVM Digital"
                       class="w-full bg-white/5 border border-white/10 text-white text-sm font-light px-4 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/60">
            </div>

            <p id="inline-img-error" class="hidden text-xs text-red-400 bg-red-500/10 border border-red-500/20 rounded-xl px-3.5 py-2"></p>
        </div>

        <div class="flex items-center justify-end gap-3 px-5 sm:px-6 py-4 border-t border-white/10 bg-black/20 shrink-0">
            <button type="button" onclick="closeInlineImageModal()"
                    class="px-4 py-2 rounded-xl text-xs font-medium text-white/70 hover:text-white bg-white/5 hover:bg-white/10 transition-colors">
                Batal
            </button>
            <button type="button" id="inline-img-submit-btn" onclick="submitInlineImageModal()"
                    class="px-5 py-2.5 rounded-xl text-xs font-bold bg-[#9acb03] hover:bg-[#89b502] text-[#053d33] transition-colors shadow-md">
                Sisipkan Gambar
            </button>
        </div>
    </div>
</div>

{{-- Toolbar Interaktif & Drag Handle saat Mengklik Gambar di Dalam Editor --}}
<div id="hvm-img-toolbar"
     class="fixed z-[9998] hidden flex-wrap items-center gap-1.5 bg-[#0d1f15] text-white border border-white/20 rounded-xl px-3 py-2 shadow-2xl text-xs">
    <div class="flex items-center gap-1">
        <button type="button" onclick="resizeSelectedQuillImg('25%')" class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] font-semibold transition-colors">25%</button>
        <button type="button" onclick="resizeSelectedQuillImg('32%')" class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] font-semibold transition-colors">32%</button>
        <button type="button" onclick="resizeSelectedQuillImg('48%')" class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] font-semibold transition-colors">48%</button>
        <button type="button" onclick="resizeSelectedQuillImg('75%')" class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] font-semibold transition-colors">75%</button>
        <button type="button" onclick="resizeSelectedQuillImg('100%')" class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] font-semibold transition-colors">100%</button>
    </div>
    <div class="flex items-center gap-1.5 border-l border-white/15 pl-2">
        <input type="range" id="hvm-img-range" min="20" max="100" value="100"
               oninput="resizeSelectedQuillImg(this.value + '%')"
               class="w-20 accent-[#9acb03] cursor-pointer" title="Geser ukuran gambar">
        <span id="hvm-img-pct" class="tabular-nums text-[#9acb03] font-semibold w-9 text-right">100%</span>
    </div>
    <div class="flex items-center gap-1 border-l border-white/15 pl-2">
        <button type="button" onclick="addImageBesideSelected()"
                class="px-2.5 py-1 rounded bg-[#9acb03] hover:bg-[#8ab702] text-[#053d33] font-bold transition-colors"
                title="Perkecil bila perlu dan upload gambar lagi tepat di sampingnya">
            + Gambar Sampingnya
        </button>
        <button type="button" onclick="editSelectedQuillImg({ cropRatio: 'free' })"
                class="px-2 py-1 rounded bg-white/10 hover:bg-[#9acb03] hover:text-[#053d33] text-white font-semibold transition-colors">
            Crop
        </button>
        <button type="button" onclick="editSelectedQuillImg()"
                class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-white transition-colors">
            Alt/Link
        </button>
        <button type="button" onclick="deleteSelectedQuillImg()"
                class="px-2 py-1 rounded bg-red-500/20 hover:bg-red-500/40 text-red-300 transition-colors">
            Hapus
        </button>
    </div>
</div>

<div id="hvm-img-drag-handle"
     title="Tarik untuk memperbesar / memperkecil gambar"
     class="fixed z-[9998] hidden w-4 h-4 rounded-sm bg-[#9acb03] border-2 border-[#053d33] shadow-lg cursor-nwse-resize"></div>

<script>
(function () {
    // 1. Custom Quill Image Blot yang menjaga src, alt, style (width & inline-block layout)
    if (typeof Quill !== 'undefined') {
        const BaseImage = Quill.import('formats/image');
        class HvmImageBlot extends BaseImage {
            static create(value) {
                const src = typeof value === 'string' ? value : (value && value.url ? value.url : '');
                const node = super.create(src);
                node.setAttribute('loading', 'lazy');
                if (value && typeof value === 'object') {
                    if (value.alt) node.setAttribute('alt', value.alt);
                    if (value.style) node.setAttribute('style', value.style);
                }
                return node;
            }
            static value(node) {
                const src   = node.getAttribute('src');
                const alt   = node.getAttribute('alt');
                const style = node.getAttribute('style');
                if (!alt && !style) return src;
                const obj = { url: src };
                if (alt) obj.alt = alt;
                if (style) obj.style = style;
                return obj;
            }
            static formats(node) {
                const formats = {};
                if (node.hasAttribute('alt')) formats.alt = node.getAttribute('alt');
                if (node.hasAttribute('style')) formats.style = node.getAttribute('style');
                return formats;
            }
            format(name, value) {
                if (name === 'alt' || name === 'style') {
                    if (value) {
                        this.domNode.setAttribute(name, value);
                    } else {
                        this.domNode.removeAttribute(name);
                    }
                } else {
                    super.format(name, value);
                }
            }
        }
        Quill.register(HvmImageBlot, true);
    }

    let savedRange = null;
    let modalMode  = 'insert'; // 'insert' | 'edit'
    let activeImg  = null;

    function buildWidthStyle(widthVal) {
        const pct = parseInt(String(widthVal), 10) || 100;
        if (pct >= 98) {
            return 'width: 100%;';
        }
        return `width: ${pct}%; display: inline-block; vertical-align: top; margin-right: 8px;`;
    }

    function getImgPct(imgEl) {
        const m = (imgEl.getAttribute('style') || '').match(/width\s*:\s*(\d+)/i);
        if (m) return Math.min(100, Math.max(20, parseInt(m[1], 10)));
        const editorW = imgEl.closest('.ql-editor')?.clientWidth || 700;
        return Math.min(100, Math.max(20, Math.round((imgEl.clientWidth / editorW) * 100)));
    }

    function positionOverlay() {
        const toolbar = document.getElementById('hvm-img-toolbar');
        const handle  = document.getElementById('hvm-img-drag-handle');
        if (!activeImg || !document.body.contains(activeImg)) {
            toolbar.classList.add('hidden');
            toolbar.classList.remove('flex');
            handle.classList.add('hidden');
            return;
        }
        const r = activeImg.getBoundingClientRect();
        toolbar.classList.remove('hidden');
        toolbar.classList.add('flex');
        const topPos = Math.max(8, r.top - toolbar.offsetHeight - 8);
        const leftPos = Math.max(8, Math.min(window.innerWidth - toolbar.offsetWidth - 8, r.left));
        toolbar.style.top  = topPos + 'px';
        toolbar.style.left = leftPos + 'px';

        handle.classList.remove('hidden');
        handle.style.top  = (r.bottom - 8) + 'px';
        handle.style.left = (r.right - 8) + 'px';

        const pct = getImgPct(activeImg);
        document.getElementById('hvm-img-range').value = pct;
        document.getElementById('hvm-img-pct').textContent = pct + '%';
    }

    function clearImgSelection() {
        document.querySelectorAll('.ql-editor img.hvm-img-selected').forEach(el => el.classList.remove('hvm-img-selected'));
        activeImg = null;
        document.getElementById('hvm-img-toolbar').classList.add('hidden');
        document.getElementById('hvm-img-toolbar').classList.remove('flex');
        document.getElementById('hvm-img-drag-handle').classList.add('hidden');
    }

    window.resizeSelectedQuillImg = function (widthVal) {
        if (!activeImg || typeof quill === 'undefined') return;
        const pct = Math.min(100, Math.max(20, parseInt(String(widthVal), 10) || 100));
        const styleStr = buildWidthStyle(pct + '%');
        activeImg.setAttribute('style', styleStr);
        const blot = Quill.find(activeImg);
        if (blot) {
            const idx = quill.getIndex(blot);
            quill.formatText(idx, 1, 'style', styleStr, 'user');
        }
        positionOverlay();
    };

    window.addImageBesideSelected = function () {
        if (!activeImg || typeof quill === 'undefined') return;
        if (getImgPct(activeImg) > 49) {
            resizeSelectedQuillImg('48%');
        }
        const blot = Quill.find(activeImg);
        if (blot) {
            const idx = quill.getIndex(blot);
            savedRange = { index: idx + 1, length: 0 };
        }
        openInlineImageModal({ defaultWidth: '48%' });
    };

    window.editSelectedQuillImg = function (extraOpts) {
        if (!activeImg || typeof quill === 'undefined') return;
        const blot = Quill.find(activeImg);
        if (blot) {
            savedRange = { index: quill.getIndex(blot), length: 1 };
        }
        const linkEl = activeImg.closest('a');
        openInlineImageModal(Object.assign({
            mode: 'edit',
            url: activeImg.getAttribute('src') || '',
            alt: activeImg.getAttribute('alt') || '',
            link: linkEl ? (linkEl.getAttribute('href') || '') : '',
            defaultWidth: getImgPct(activeImg) + '%'
        }, extraOpts || {}));
    };

    window.deleteSelectedQuillImg = function () {
        if (!activeImg || typeof quill === 'undefined') return;
        const blot = Quill.find(activeImg);
        if (blot) {
            const idx = quill.getIndex(blot);
            quill.deleteText(idx, 1, 'user');
        }
        clearImgSelection();
    };

    // === Cropper State ===
    let cropMode = 'none'; // 'none' | 'free' | '16:9' | '4:3' | '1:1'
    let cropRect = { x: 0, y: 0, w: 0, h: 0 };
    let cropAction = null; // null | { type: 'move'|'nw'|'ne'|'sw'|'se', startX, startY, startRect }
    let cropObjectUrl = null;
    let cropSourceFromFile = false;

    const cropRatioValue = (ratio) => ({
        '16:9': 16 / 9,
        '4:3': 4 / 3,
        '1:1': 1,
    })[ratio] || null;

    function updateCropButtons() {
        document.querySelectorAll('.crop-ratio-btn').forEach(btn => {
            const active = btn.dataset.cropRatio === cropMode;
            btn.className = active
                ? 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#9acb03] text-[#053d33] transition-colors'
                : 'crop-ratio-btn px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/10 text-white/75 hover:bg-white/20 transition-colors';
        });
    }

    function renderCropOverlay() {
        const img = document.getElementById('inline-crop-img');
        const rectEl = document.getElementById('inline-crop-rect');
        const dimsEl = document.getElementById('inline-crop-dims');
        const hintEl = document.getElementById('inline-crop-hint');
        if (!img || !rectEl) return;

        if (cropMode === 'none' || !img.clientWidth || !img.clientHeight) {
            rectEl.classList.add('hidden');
            if (dimsEl) dimsEl.textContent = (img.naturalWidth ? `${img.naturalWidth} × ${img.naturalHeight} px` : '');
            if (hintEl) hintEl.textContent = 'Menggunakan ukuran penuh asli gambar.';
            return;
        }

        rectEl.classList.remove('hidden');
        rectEl.style.left   = cropRect.x + 'px';
        rectEl.style.top    = cropRect.y + 'px';
        rectEl.style.width  = cropRect.w + 'px';
        rectEl.style.height = cropRect.h + 'px';

        const natW = Math.max(1, Math.round(cropRect.w * (img.naturalWidth / img.clientWidth)));
        const natH = Math.max(1, Math.round(cropRect.h * (img.naturalHeight / img.clientHeight)));
        if (dimsEl) dimsEl.textContent = `${natW} × ${natH} px`;
        if (hintEl) hintEl.textContent = 'Seret kotak atau 4 sudut hijau untuk mengatur area potong.';
    }

    window.setInlineCropRatio = function (ratio) {
        cropMode = ratio || 'none';
        updateCropButtons();
        const img = document.getElementById('inline-crop-img');
        const sw = img ? img.clientWidth : 0;
        const sh = img ? img.clientHeight : 0;

        if (cropMode !== 'none' && sw > 20 && sh > 20) {
            const ar = cropRatioValue(cropMode);
            if (!ar) {
                const padX = Math.round(sw * 0.08);
                const padY = Math.round(sh * 0.08);
                cropRect = { x: padX, y: padY, w: Math.max(24, sw - padX * 2), h: Math.max(24, sh - padY * 2) };
            } else {
                let w = sw * 0.88;
                let h = w / ar;
                if (h > sh * 0.88) {
                    h = sh * 0.88;
                    w = h * ar;
                }
                w = Math.max(24, Math.round(w));
                h = Math.max(24, Math.round(h));
                cropRect = {
                    x: Math.round((sw - w) / 2),
                    y: Math.round((sh - h) / 2),
                    w,
                    h,
                };
            }
        }
        renderCropOverlay();
    };

    function loadInlineCropPreview(srcUrl, defaultRatio, isLocalFile) {
        const section = document.getElementById('inline-crop-section');
        const img = document.getElementById('inline-crop-img');
        if (!section || !img) return;
        cropSourceFromFile = !!isLocalFile;

        if (!srcUrl) {
            section.classList.add('hidden');
            cropMode = 'none';
            return;
        }

        img.onload = function () {
            section.classList.remove('hidden');
            setInlineCropRatio(defaultRatio || 'none');
        };
        img.onerror = function () {
            section.classList.add('hidden');
        };
        img.src = srcUrl;
    }

    function exportCroppedBlob() {
        return new Promise((resolve, reject) => {
            const img = document.getElementById('inline-crop-img');
            if (!img || !img.complete || !img.naturalWidth || cropMode === 'none') {
                return resolve(null);
            }
            const sx = Math.max(0, Math.round(cropRect.x * (img.naturalWidth / img.clientWidth)));
            const sy = Math.max(0, Math.round(cropRect.y * (img.naturalHeight / img.clientHeight)));
            const sw = Math.max(10, Math.min(img.naturalWidth - sx, Math.round(cropRect.w * (img.naturalWidth / img.clientWidth))));
            const sh = Math.max(10, Math.min(img.naturalHeight - sy, Math.round(cropRect.h * (img.naturalHeight / img.clientHeight))));

            const outW = Math.min(1200, sw);
            const outH = Math.max(1, Math.round(outW * (sh / sw)));
            const canvas = document.createElement('canvas');
            canvas.width = outW;
            canvas.height = outH;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, sx, sy, sw, sh, 0, 0, outW, outH);

            try {
                canvas.toBlob(blob => {
                    if (!blob) return reject(new Error('Gagal memproses hasil crop gambar.'));
                    resolve(blob);
                }, 'image/webp', 0.92);
            } catch (err) {
                reject(new Error('Gambar URL eksternal diblokir CORS untuk crop. Upload file langsung agar bisa di-crop.'));
            }
        });
    }

    window.openInlineImageModal = function (opts) {
        opts = opts || {};
        modalMode = opts.mode || 'insert';
        if (modalMode === 'insert' && typeof quill !== 'undefined' && !opts.defaultWidth) {
            savedRange = quill.getSelection(true);
        }
        const modal = document.getElementById('inline-image-modal');
        const err   = document.getElementById('inline-img-error');
        document.getElementById('inline-img-file').value = '';
        if (cropObjectUrl) { URL.revokeObjectURL(cropObjectUrl); cropObjectUrl = null; }
        const dropLbl = document.getElementById('inline-img-drop-label');
        if (dropLbl) dropLbl.textContent = 'Seret foto ke sini, paste (Ctrl+V), atau klik untuk memilih file';
        document.getElementById('inline-img-url').value  = opts.url || '';
        document.getElementById('inline-img-alt').value  = opts.alt || '';
        document.getElementById('inline-img-link').value = opts.link || '';

        const widthSel = document.getElementById('inline-img-width');
        const targetW  = opts.defaultWidth || '100%';
        if ([...widthSel.options].some(o => o.value === targetW)) {
            widthSel.value = targetW;
        } else {
            widthSel.value = parseInt(targetW, 10) <= 50 ? '48%' : '100%';
        }

        document.getElementById('inline-img-modal-title').textContent = modalMode === 'edit' ? 'Edit & Crop Gambar Artikel' : 'Sisipkan Gambar Artikel';
        err.classList.add('hidden');
        err.textContent = '';
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (opts.url) {
            loadInlineCropPreview(opts.url, opts.cropRatio || 'none', false);
        } else {
            document.getElementById('inline-crop-section')?.classList.add('hidden');
            cropMode = 'none';
            updateCropButtons();
        }
        document.getElementById('inline-img-alt').focus();
    };

    window.closeInlineImageModal = function () {
        const modal = document.getElementById('inline-image-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (cropObjectUrl) { URL.revokeObjectURL(cropObjectUrl); cropObjectUrl = null; }
    };

    window.fillInlineAltFromTitle = function () {
        const titleVal = (document.getElementById('title-input')?.value || '').trim();
        if (titleVal) {
            document.getElementById('inline-img-alt').value = titleVal;
        }
    };

    window.submitInlineImageModal = async function () {
        const fileInput = document.getElementById('inline-img-file');
        const urlInput  = document.getElementById('inline-img-url');
        const altInput  = document.getElementById('inline-img-alt');
        const linkInput = document.getElementById('inline-img-link');
        const widthSel  = document.getElementById('inline-img-width');
        const errBox    = document.getElementById('inline-img-error');
        const submitBtn = document.getElementById('inline-img-submit-btn');

        const showError = (msg) => {
            errBox.textContent = msg;
            errBox.classList.remove('hidden');
        };
        errBox.classList.add('hidden');

        const file    = fileInput.files && fileInput.files[0];
        let imageUrl  = urlInput.value.trim();
        const altText = altInput.value.trim();
        const linkUrl = linkInput.value.trim();
        const styleVal = buildWidthStyle(widthSel.value || '100%');

        if (!file && !imageUrl) {
            return showError('Pilih file gambar dari komputer atau masukkan URL gambar.');
        }
        if (!altText) {
            return showError('Alt text wajib diisi untuk SEO dan aksesibilitas.');
        }
        if (linkUrl && !/^(https?:\/\/|\/)/i.test(linkUrl)) {
            return showError('Link tujuan harus diawali https://, http://, atau /.');
        }

        try {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengunggah...';

            let uploadFile = file || null;
            if (cropMode !== 'none') {
                const croppedBlob = await exportCroppedBlob();
                if (croppedBlob) {
                    uploadFile = new File([croppedBlob], 'cropped-article-image.webp', { type: croppedBlob.type || 'image/webp' });
                }
            }

            if (uploadFile) {
                const fd = new FormData();
                fd.append('image', uploadFile);
                fd.append('alt', altText);
                fd.append('title', document.getElementById('title-input')?.value || '');

                const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const res = await fetch('{{ route("admin.articles.upload-inline-image") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || !json.url) {
                    throw new Error(json.message || 'Gagal mengunggah gambar ke server.');
                }
                imageUrl = json.url;
            }

            if (typeof quill !== 'undefined') {
                if (modalMode === 'edit' && savedRange && savedRange.length === 1) {
                    quill.deleteText(savedRange.index, 1, 'user');
                }
                const idx = savedRange ? savedRange.index : quill.getLength();
                quill.insertEmbed(idx, 'image', { url: imageUrl, alt: altText, style: styleVal }, 'user');
                quill.formatText(idx, 1, 'link', linkUrl ? linkUrl : false, 'user');
                quill.setSelection(idx + 1, 0);
            }

            clearImgSelection();
            closeInlineImageModal();
        } catch (e) {
            showError(e.message || 'Terjadi kesalahan saat menyisipkan gambar.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Sisipkan Gambar';
        }
    };

    // Pointer handlers (mouse & touch) untuk crop box interaktif
    const cropRectEl = document.getElementById('inline-crop-rect');
    const getClientXY = (e) => {
        const pt = (e.touches && e.touches[0]) ? e.touches[0] : e;
        return { cx: pt.clientX, cy: pt.clientY };
    };
    const startCropDrag = (e) => {
        if (cropMode === 'none') return;
        const handle = e.target.closest('[data-handle]')?.dataset.handle;
        const { cx, cy } = getClientXY(e);
        cropAction = {
            type: handle || 'move',
            startX: cx,
            startY: cy,
            startRect: { ...cropRect },
        };
        e.preventDefault();
        e.stopPropagation();
    };
    const moveCropDrag = (e) => {
        if (!cropAction) return;
        const img = document.getElementById('inline-crop-img');
        if (!img) return;
        const sw = img.clientWidth;
        const sh = img.clientHeight;
        const { cx, cy } = getClientXY(e);
        const dx = cx - cropAction.startX;
        const dy = cy - cropAction.startY;
        const sr = cropAction.startRect;
        const minSize = 24;
        const ar = cropRatioValue(cropMode);

        let { x, y, w, h } = sr;

        if (cropAction.type === 'move') {
            x = Math.max(0, Math.min(sw - w, sr.x + dx));
            y = Math.max(0, Math.min(sh - h, sr.y + dy));
        } else {
            if (cropAction.type === 'se') {
                w = Math.max(minSize, Math.min(sw - sr.x, sr.w + dx));
                h = ar ? (w / ar) : Math.max(minSize, Math.min(sh - sr.y, sr.h + dy));
                if (ar && sr.y + h > sh) { h = sh - sr.y; w = h * ar; }
            } else if (cropAction.type === 'sw') {
                const maxW = sr.x + sr.w;
                w = Math.max(minSize, Math.min(maxW, sr.w - dx));
                h = ar ? (w / ar) : Math.max(minSize, Math.min(sh - sr.y, sr.h + dy));
                if (ar && sr.y + h > sh) { h = sh - sr.y; w = h * ar; }
                x = maxW - w;
            } else if (cropAction.type === 'ne') {
                const maxH = sr.y + sr.h;
                w = Math.max(minSize, Math.min(sw - sr.x, sr.w + dx));
                h = ar ? (w / ar) : Math.max(minSize, Math.min(maxH, sr.h - dy));
                if (ar && h > maxH) { h = maxH; w = h * ar; }
                y = maxH - h;
            } else if (cropAction.type === 'nw') {
                const maxW = sr.x + sr.w;
                const maxH = sr.y + sr.h;
                w = Math.max(minSize, Math.min(maxW, sr.w - dx));
                h = ar ? (w / ar) : Math.max(minSize, Math.min(maxH, sr.h - dy));
                if (ar && h > maxH) { h = maxH; w = h * ar; }
                x = maxW - w;
                y = maxH - h;
            }
        }

        cropRect = { x: Math.round(x), y: Math.round(y), w: Math.round(w), h: Math.round(h) };
        renderCropOverlay();
    };
    const endCropDrag = () => { cropAction = null; };

    if (cropRectEl) {
        cropRectEl.addEventListener('mousedown', startCropDrag);
        cropRectEl.addEventListener('touchstart', startCropDrag, { passive: false });
        document.addEventListener('mousemove', moveCropDrag);
        document.addEventListener('touchmove', moveCropDrag, { passive: false });
        document.addEventListener('mouseup', endCropDrag);
        document.addEventListener('touchend', endCropDrag);
    }

    document.getElementById('inline-img-url')?.addEventListener('change', function () {
        const val = this.value.trim();
        if (val && !(document.getElementById('inline-img-file')?.files?.length)) {
            loadInlineCropPreview(val, cropMode === 'none' ? 'none' : cropMode, false);
        }
    });

    // Event listener klik gambar di editor + drag resize interaktif
    document.addEventListener('click', function (e) {
        const img = e.target.closest('.ql-editor img');
        if (img) {
            e.preventDefault();
            clearImgSelection();
            activeImg = img;
            activeImg.classList.add('hvm-img-selected');
            positionOverlay();
            return;
        }
        if (!e.target.closest('#hvm-img-toolbar') && !e.target.closest('#hvm-img-drag-handle') && !e.target.closest('#inline-image-modal')) {
            clearImgSelection();
        }
    });

    window.addEventListener('scroll', positionOverlay, true);
    window.addEventListener('resize', positionOverlay);

    // Drag corner handle untuk resize interaktif dengan mouse
    const dragHandle = document.getElementById('hvm-img-drag-handle');
    let isDragging = false;
    let startX = 0;
    let startW = 0;

    dragHandle.addEventListener('mousedown', function (e) {
        if (!activeImg) return;
        e.preventDefault();
        isDragging = true;
        startX = e.clientX;
        startW = activeImg.getBoundingClientRect().width;
    });

    document.addEventListener('mousemove', function (e) {
        if (!isDragging || !activeImg) return;
        const editorW = activeImg.closest('.ql-editor')?.clientWidth || 700;
        const nextPx = Math.max(80, Math.min(editorW, startW + (e.clientX - startX)));
        const pct = Math.min(100, Math.max(20, Math.round((nextPx / editorW) * 100)));
        resizeSelectedQuillImg(pct + '%');
    });

    document.addEventListener('mouseup', function () {
        isDragging = false;
    });

    // Drag & Drop + Paste di Modal Upload Gambar Body Artikel
    const inlineDrop = document.getElementById('inline-img-dropzone');
    const inlineFileInput = document.getElementById('inline-img-file');
    const inlineDropLabel = document.getElementById('inline-img-drop-label');
    if (inlineDrop && inlineFileInput) {
        const assignInlineFile = (f) => {
            if (!f || !f.type.startsWith('image/')) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(f);
                inlineFileInput.files = dt.files;
            } catch (err) {}
            if (inlineDropLabel) {
                inlineDropLabel.textContent = 'File dipilih: ' + (f.name || 'clipboard-image') + ' (' + Math.max(1, Math.round(f.size / 1024)) + ' KB)';
            }
            if (cropObjectUrl) URL.revokeObjectURL(cropObjectUrl);
            cropObjectUrl = URL.createObjectURL(f);
            loadInlineCropPreview(cropObjectUrl, cropMode === 'none' ? 'none' : cropMode, true);
        };
        ['dragenter', 'dragover'].forEach(evt => inlineDrop.addEventListener(evt, e => {
            e.preventDefault(); e.stopPropagation();
            inlineDrop.classList.add('border-[#9acb03]', 'bg-[#9acb03]/10');
        }));
        ['dragleave', 'dragend'].forEach(evt => inlineDrop.addEventListener(evt, e => {
            e.preventDefault(); e.stopPropagation();
            inlineDrop.classList.remove('border-[#9acb03]', 'bg-[#9acb03]/10');
        }));
        inlineDrop.addEventListener('drop', e => {
            e.preventDefault(); e.stopPropagation();
            inlineDrop.classList.remove('border-[#9acb03]', 'bg-[#9acb03]/10');
            if (e.dataTransfer?.files?.length) assignInlineFile(e.dataTransfer.files[0]);
        });
        inlineFileInput.addEventListener('change', () => {
            if (inlineFileInput.files?.[0]) assignInlineFile(inlineFileInput.files[0]);
        });
        document.getElementById('inline-image-modal')?.addEventListener('paste', e => {
            const item = [...(e.clipboardData?.items || [])].find(i => i.type.startsWith('image/'));
            if (item) {
                const blob = item.getAsFile();
                if (blob) assignInlineFile(blob);
            }
        });
    }
})();
</script>
