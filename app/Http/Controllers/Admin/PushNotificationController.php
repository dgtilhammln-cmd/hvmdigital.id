<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminPushSubscription;
use App\Services\AdminWebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    public function config(): JsonResponse
    {
        AdminPushSubscription::ensureSchema();
        $userId = session('admin_id');

        return response()->json([
            'publicKey' => AdminWebPushService::getPublicKey(),
            'subscribedCount' => AdminPushSubscription::where('user_id', $userId)->count(),
            'totalSubscriptions' => AdminPushSubscription::count(),
        ]);
    }

    public function subscribe(Request $request): JsonResponse
    {
        AdminPushSubscription::ensureSchema();

        $validated = $request->validate([
            'endpoint' => 'required|url|max:1000',
            'keys.p256dh' => 'required|string|max:255',
            'keys.auth' => 'required|string|max:255',
            'contentEncoding' => 'nullable|string|max:32',
        ]);

        $hash = hash('sha256', $validated['endpoint']);

        AdminPushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'user_id' => session('admin_id'),
                'endpoint' => $validated['endpoint'],
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'last_used_at' => now(),
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        AdminPushSubscription::ensureSchema();
        $endpoint = (string) $request->input('endpoint', '');
        if ($endpoint !== '') {
            AdminPushSubscription::where('endpoint_hash', hash('sha256', $endpoint))->delete();
        }
        return response()->json(['ok' => true]);
    }

    public function test(): JsonResponse
    {
        $result = AdminWebPushService::broadcast([
            'title' => 'Notifikasi HVM Digital Aktif',
            'body' => 'Push notification PWA sudah terhubung. Artikel baru & leads masuk akan langsung muncul di sini.',
            'url' => url('/admin'),
            'tag' => 'hvm-test-' . time(),
        ]);

        return response()->json([
            'ok' => ($result['sent'] ?? 0) > 0,
            'result' => $result,
        ]);
    }
}
