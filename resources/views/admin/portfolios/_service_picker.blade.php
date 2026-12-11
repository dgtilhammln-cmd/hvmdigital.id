@php
    $selectedIds = collect(old('service_ids', $selectedServiceIds ?? []))->map(fn($id) => (int) $id)->all();
@endphp

<div x-data="{ searchSvc: '' }" class="bg-[#0a1f12] border border-white/10 rounded-xl p-4 sm:p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <label class="block text-white/85 text-xs font-semibold">Layanan Terkait <span class="text-[#9acb03]">*</span></label>
            <p class="text-white/40 text-[11px] mt-0.5">
                Pilih satu atau lebih layanan. Portofolio otomatis muncul di halaman layanan terkait (jika memilih Pembuatan Website, otomatis tampil juga di landing page semua kota).
            </p>
        </div>
        <input type="text"
               x-model="searchSvc"
               placeholder="Cari layanan..."
               class="w-full sm:w-52 bg-[#0d1f15] border border-white/10 rounded-lg px-3 py-1.5 text-white text-xs placeholder-white/30 focus:border-[#9acb03] outline-none">
    </div>

    <div class="space-y-4 max-h-80 overflow-y-auto pr-1">
        @foreach($groupedServices as $catKey => $group)
            @if($group['items']->count() > 0)
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#9acb03] mb-2">
                    {{ $group['title'] }} ({{ $group['items']->count() }})
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach($group['items'] as $svc)
                        @php $isChecked = in_array((int) $svc->id, $selectedIds, true); @endphp
                        <label x-show="!searchSvc || (@js(mb_strtolower($svc->name))).includes(searchSvc.toLowerCase())"
                               class="flex items-start gap-2.5 p-2.5 rounded-lg border border-white/10 bg-[#0d1f15] hover:border-[#9acb03]/40 cursor-pointer transition-colors">
                            <input type="checkbox"
                                   name="service_ids[]"
                                   value="{{ $svc->id }}"
                                   @checked($isChecked)
                                   class="mt-0.5 w-4 h-4 shrink-0 text-[#9acb03] bg-transparent border-white/25 rounded focus:ring-[#9acb03]">
                            <span class="text-xs text-white/85 leading-snug select-none">{{ $svc->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>
