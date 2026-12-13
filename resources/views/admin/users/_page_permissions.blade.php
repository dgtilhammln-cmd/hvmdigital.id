@php
    $catalog = \App\Models\User::adminPermissionCatalog();
    $grouped = [];
    foreach ($catalog as $permKey => $meta) {
        $grouped[$meta['group']][$permKey] = $meta;
    }
    $selectedPages = old('allowed_pages', $selectedPages ?? []);
    if (!is_array($selectedPages)) {
        $selectedPages = [];
    }
@endphp

<div style="margin-bottom:22px;padding:18px;border:1px solid #e5e7eb;border-radius:14px;background:#f9fafb;">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #e5e7eb;">
        <div>
            <label class="form-label" style="margin:0;font-size:14px;color:#111827;">Izin Akses Halaman Sidebar</label>
            <p style="margin:3px 0 0;font-size:12px;color:#6b7280;">Halaman yang tidak dicentang tidak tampil di sidebar dan tidak bisa dibuka langsung lewat URL.</p>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:6px;">
            <button type="button" onclick="toggleAllPermPages(true)" class="btn-secondary" style="padding:5px 10px;font-size:11px;">Pilih Semua</button>
            <button type="button" onclick="toggleAllPermPages(false)" class="btn-secondary" style="padding:5px 10px;font-size:11px;">Hapus Semua</button>
            <button type="button" onclick="applyRolePreset(true)" class="btn-secondary" style="padding:5px 10px;font-size:11px;">Default Role</button>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px;">
        @foreach($grouped as $groupName => $items)
        <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#059669;margin-bottom:10px;">
                {{ $groupName }}
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
                @foreach($items as $permKey => $meta)
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:#111827;user-select:none;">
                    <input type="checkbox"
                           name="allowed_pages[]"
                           value="{{ $permKey }}"
                           class="perm-page-checkbox"
                           {{ in_array($permKey, $selectedPages, true) ? 'checked' : '' }}
                           style="width:16px;height:16px;accent-color:#059669;cursor:pointer;flex-shrink:0;">
                    <span>{{ $meta['label'] }}</span>
                </label>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
function toggleAllPermPages(checked) {
    document.querySelectorAll('.perm-page-checkbox').forEach(cb => { cb.checked = checked; });
}

function applyRolePreset(force) {
    const roleSelect = document.querySelector('select[name="role"]');
    if (!roleSelect) return;
    const role = roleSelect.value;
    const presets = {
        admin: @json(array_keys($catalog)),
        copywriter: ['dashboard', 'articles', 'article-categories'],
        magang: ['dashboard', 'articles', 'article-categories'],
    };
    const targets = presets[role] || [];
    document.querySelectorAll('.perm-page-checkbox').forEach(cb => {
        cb.checked = targets.includes(cb.value);
    });
}
</script>
