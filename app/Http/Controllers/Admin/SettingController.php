<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index()
    {
        if (!Setting::where('group', 'feeds')->exists()) {
            (new \Database\Seeders\SettingsSeeder())->run();
        }

        // Pastikan setting toggle feeds & Google Maps tersedia di database produksi
        $requiredSettings = [
            ['key' => 'instagram_feed_enabled', 'value' => '1', 'group' => 'feeds', 'type' => 'boolean', 'label' => 'Tampilkan Section Instagram Feeds'],
            ['key' => 'google_maps_url', 'value' => 'https://maps.app.goo.gl/Go9K4eZvAqbxz3iS6', 'group' => 'google', 'type' => 'text', 'label' => 'Link Google Maps Profil Bisnis'],
            ['key' => 'google_place_id', 'value' => '', 'group' => 'google', 'type' => 'text', 'label' => 'Google Place ID (Opsional)'],
            ['key' => 'google_places_api_key', 'value' => '', 'group' => 'google', 'type' => 'text', 'label' => 'Google Places API Key (Top 5 Ulasan Resmi)'],
            ['key' => 'google_serpapi_key', 'value' => '', 'group' => 'google', 'type' => 'text', 'label' => 'SerpApi Key (Opsional - Tarik Seluruh 39+ Ulasan & Profil)'],
        ];
        foreach ($requiredSettings as $reqSetting) {
            Setting::firstOrCreate(['key' => $reqSetting['key']], $reqSetting);
        }

        // Pastikan semua key client_* masuk ke group 'clients'
        Setting::where(function ($q) {
            $q->where('key', 'like', 'client_%_logo')
              ->orWhere('key', 'like', 'client_%_alt');
        })->where(function ($q) {
            $q->whereNull('group')->orWhere('group', '!=', 'clients');
        })->update(['group' => 'clients']);

        $clientSlotNumbers = Setting::where('key', 'like', 'client_%_logo')
            ->orWhere('key', 'like', 'client_%_alt')
            ->pluck('key')
            ->map(fn ($k) => preg_match('/^client_(\d+)_(?:logo|alt)$/', $k, $m) ? (int) $m[1] : null)
            ->filter()
            ->merge(range(1, 8))
            ->unique()
            ->sort()
            ->values()
            ->all();

        $settings = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings', 'clientSlotNumbers'));
    }

    public function update(Request $request)
    {
        // Get all submitted fields except Laravel system fields
        $data = $request->except(['_token', '_method', '_active_tab', 'delete_client_slots', 'clear_client_logos']);

        // Hapus logo pada slot tertentu jika diminta
        foreach ((array) $request->input('clear_client_logos', []) as $slot) {
            if (is_numeric($slot)) {
                Setting::where('key', "client_{$slot}_logo")->update(['value' => '']);
            }
        }

        // Hapus slot tambahan (> 8) jika diminta
        foreach ((array) $request->input('delete_client_slots', []) as $slot) {
            $slotInt = (int) $slot;
            if ($slotInt > 8) {
                Setting::whereIn('key', ["client_{$slotInt}_logo", "client_{$slotInt}_alt"])->delete();
                unset($data["client_{$slotInt}_alt"], $data["client_{$slotInt}_logo"]);
            }
        }

        foreach ($data as $key => $value) {
            // Skip file fields here - handled below
            if ($request->hasFile($key)) {
                continue;
            }
            if (preg_match('/^client_(\d+)_alt$/', $key, $m)) {
                $slotNum = (int) $m[1];
                $hasUploadOrValue = $request->hasFile("client_{$slotNum}_logo")
                    || trim((string) $value) !== ''
                    || Setting::where('key', $key)->exists();
                if ($hasUploadOrValue) {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        [
                            'value' => $value ?? '',
                            'group' => 'clients',
                            'type'  => 'text',
                            'label' => "Alt Text Klien {$slotNum}",
                        ]
                    );
                }
                continue;
            }
            // Only save if setting exists in DB (prevents arbitrary key injection)
            if (Setting::where('key', $key)->exists()) {
                Setting::set($key, $value);
            }
        }

        // Now handle file uploads separately
        foreach ($request->allFiles() as $key => $file) {
            // Validate it's an image
            if (!in_array($file->getMimeType(), [
                'image/jpeg','image/png','image/gif','image/webp','image/svg+xml','image/x-icon','image/vnd.microsoft.icon'
            ])) {
                continue;
            }
            if ($key === 'og_image_default' || $key === 'favicon') {
                $result = $this->imageService->uploadOriginal($file, 'settings');
            } else {
                $result = $this->imageService->uploadAndConvert($file, 'settings');
            }

            if (preg_match('/^client_(\d+)_logo$/', $key, $m)) {
                $slotNum = (int) $m[1];
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $result['path'],
                        'group' => 'clients',
                        'type'  => 'image',
                        'label' => "Logo Klien {$slotNum}",
                    ]
                );
                Setting::firstOrCreate(
                    ['key' => "client_{$slotNum}_alt"],
                    [
                        'value' => $request->input("client_{$slotNum}_alt", ''),
                        'group' => 'clients',
                        'type'  => 'text',
                        'label' => "Alt Text Klien {$slotNum}",
                    ]
                );
            } else {
                Setting::set($key, $result['path']);
            }
        }

        // Clear settings helper cache (static cache in helpers.php won't clear, but
        // next request will be fresh)
        cache()->forget('settings_all');
        cache()->increment('google_reviews_cache_ver');

        return back()
            ->with('success', 'Pengaturan berhasil disimpan!')
            ->with('active_tab', $request->input('_active_tab'));
    }
}
