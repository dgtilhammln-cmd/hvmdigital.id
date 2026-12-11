@php
    $takeawaysLines = old('key_takeaways_text');
    if ($takeawaysLines === null && isset($article) && is_array($article->key_takeaways)) {
        $takeawaysLines = implode("\n", $article->key_takeaways);
    }

    $ent = isset($article) && is_array($article->entity_about) ? $article->entity_about : [];
    $entType     = old('entity_about.type', $ent['type'] ?? '');
    $entName     = old('entity_about.name', $ent['name'] ?? '');
    $entJobTitle = old('entity_about.job_title', $ent['job_title'] ?? '');
    $entAlt      = old('entity_about.alternate_names', isset($ent['alternate_names']) ? implode(', ', (array) $ent['alternate_names']) : '');
    $entSameAs   = old('entity_about.same_as', isset($ent['same_as']) ? implode(', ', (array) $ent['same_as']) : '');
    $entMentions = old('entity_about.mentions', isset($ent['mentions']) ? implode(', ', (array) $ent['mentions']) : '');
@endphp

<div class="pt-4 border-t border-white/5 space-y-5">
    <div>
        <label class="block text-white/80 text-sm font-medium mb-1">Key Takeaways Manual (AEO - Ringkasan Fakta Utama)</label>
        <p class="text-white/40 text-xs mb-2">Tulis 3-5 poin fakta utuh (1 baris per poin). Jika diisi, poin ini langsung tampil sebagai Ringkasan Utama untuk Google AI &amp; ChatGPT tanpa terpotong.</p>
        <textarea name="key_takeaways_text" rows="5"
                  class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-4 py-3 rounded-xl focus:outline-none focus:border-[#9acb03]/50 transition-all"
                  placeholder="Nadya Shavira (@nadshavv) adalah pengusaha muda asal Indonesia dan pendiri brand kecantikan Camille Beauty.&#10;Camille Beauty dikenal lewat produk perawatan wajah yang viral di TikTok dan marketplace nasional.">{{ $takeawaysLines }}</textarea>
    </div>

    <div class="bg-[#0a1f12] border border-white/10 rounded-xl p-5 space-y-4">
        <div>
            <p class="text-[#9acb03] text-xs font-semibold uppercase tracking-wider mb-1">Entitas Topik Utama Schema (GEO about &amp; mentions)</p>
            <p class="text-white/40 text-xs">Khusus artikel profil tokoh/brand, isi data di bawah agar Schema WebPage &amp; Article tepat sasaran (jika kosong, sistem otomatis mendeteksi dari judul &amp; isi).</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-white/70 text-xs font-medium mb-1.5">Tipe Entitas Utama</label>
                <select name="entity_about[type]" class="cms-input w-full font-light text-sm px-3.5 py-2.5 rounded-xl">
                    <option value="">Otomatis Deteksi</option>
                    <option value="Person" @selected($entType === 'Person')>Person (Tokoh / Profil)</option>
                    <option value="Organization" @selected($entType === 'Organization')>Organization (Brand / Perusahaan)</option>
                    <option value="Thing" @selected($entType === 'Thing')>Thing (Topik Umum)</option>
                </select>
            </div>
            <div>
                <label class="block text-white/70 text-xs font-medium mb-1.5">Nama Subjek Utama (contoh: Nadya Shavira)</label>
                <input type="text" name="entity_about[name]" value="{{ $entName }}"
                       class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-3.5 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/50"
                       placeholder="Nama tokoh atau topik utama">
            </div>
            <div>
                <label class="block text-white/70 text-xs font-medium mb-1.5">Nama Alternatif / Username (pisah koma)</label>
                <input type="text" name="entity_about[alternate_names]" value="{{ $entAlt }}"
                       class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-3.5 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/50"
                       placeholder="nadshavv, ndshvv">
            </div>
            <div>
                <label class="block text-white/70 text-xs font-medium mb-1.5">Profesi / Jabatan Tokoh (opsional)</label>
                <input type="text" name="entity_about[job_title]" value="{{ $entJobTitle }}"
                       class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-3.5 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/50"
                       placeholder="Pengusaha &amp; Content Creator">
            </div>
            <div class="md:col-span-2">
                <label class="block text-white/70 text-xs font-medium mb-1.5">Brand / Organisasi Disebut (mentions, pisah koma)</label>
                <input type="text" name="entity_about[mentions]" value="{{ $entMentions }}"
                       class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-3.5 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/50"
                       placeholder="Camille Beauty, Beenboo.id">
            </div>
        </div>

        <div>
            <label class="block text-white/70 text-xs font-medium mb-1.5">URL Profil Resmi / sameAs (pisah koma)</label>
            <input type="text" name="entity_about[same_as]" value="{{ $entSameAs }}"
                   class="w-full bg-white/5 border border-white/10 text-white font-light text-sm px-3.5 py-2.5 rounded-xl focus:outline-none focus:border-[#9acb03]/50"
                   placeholder="https://www.instagram.com/nadshavv, https://www.tiktok.com/@ndshvv">
        </div>
    </div>
</div>
