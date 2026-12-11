@php
    $defaultSpecs = [
        ['label' => 'Framework & Stack', 'value' => ''],
        ['label' => 'Database & Server', 'value' => ''],
        ['label' => 'Performa & SEO', 'value' => ''],
        ['label' => 'Fitur Utama', 'value' => ''],
    ];

    $existingSpecs = old('tech_specs');
    if ($existingSpecs === null) {
        $existingSpecs = (isset($portfolio) && is_array($portfolio->tech_specs) && count($portfolio->tech_specs) > 0)
            ? $portfolio->tech_specs
            : $defaultSpecs;
    }
@endphp

<div x-data="{
        rows: @js(array_values($existingSpecs)),
        addRow() { this.rows.push({ label: '', value: '' }); },
        removeRow(idx) { this.rows.splice(idx, 1); }
     }"
     class="bg-[#0a1f12] border border-white/10 rounded-xl p-4 sm:p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <label class="block text-white/85 text-xs font-semibold">Ringkasan Teknis Web (Custom Fields)</label>
            <p class="text-white/40 text-[11px] mt-0.5">
                Ditampilkan sebagai card spesifikasi teknis di halaman dedicated portofolio (contoh: Framework Laravel/Next.js, Hosting, Fitur Utama, dll). Baris yang nilainya kosong tidak akan ditampilkan.
            </p>
        </div>
        <button type="button" @click="addRow()"
                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#9acb03]/15 border border-[#9acb03]/30 text-[#9acb03] text-xs font-semibold hover:bg-[#9acb03]/25 transition-colors cursor-pointer">
            <span>+ Tambah Field Teknis</span>
        </button>
    </div>

    <div class="space-y-2.5">
        <template x-for="(row, idx) in rows" :key="idx">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-[#0d1f15] p-3 rounded-xl border border-white/10">
                <div class="sm:col-span-4">
                    <input type="text"
                           :name="'tech_specs[' + idx + '][label]'"
                           x-model="row.label"
                           placeholder="Nama Field (mis: Framework)"
                           class="w-full bg-[#0a1f12] border border-white/10 rounded-lg px-3 py-2 text-white text-xs font-medium focus:border-[#9acb03] outline-none">
                </div>
                <div class="sm:col-span-7">
                    <input type="text"
                           :name="'tech_specs[' + idx + '][value]'"
                           x-model="row.value"
                           placeholder="Nilai (mis: Laravel 12, Tailwind CSS, Cloudflare)"
                           class="w-full bg-[#0a1f12] border border-white/10 rounded-lg px-3 py-2 text-white/90 text-xs focus:border-[#9acb03] outline-none">
                </div>
                <div class="sm:col-span-1 flex justify-end">
                    <button type="button" @click="removeRow(idx)" title="Hapus Field"
                            class="p-2 text-white/30 hover:text-red-400 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
