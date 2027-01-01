<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ImageService $imageService
    ) {}

    public function edit()
    {
        User::ensureAvatarSchema();
        $user = $this->currentAdminUser();
        abort_unless($user, 403, 'Sesi akun tidak ditemukan.');

        return view('admin.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        User::ensureAvatarSchema();
        $user = $this->currentAdminUser();
        abort_unless($user, 403, 'Sesi akun tidak ditemukan.');

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'username'      => ['nullable', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'email'         => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar'        => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_avatar' => ['nullable', 'boolean'],
            'password'      => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Role dan izin halaman sengaja TIDAK boleh diubah lewat profil sendiri.
        $updates = [
            'name'     => trim($validated['name']),
            'username' => !empty($validated['username']) ? trim($validated['username']) : null,
            'email'    => trim($validated['email']),
        ];

        if ($request->boolean('remove_avatar') && $user->avatar) {
            $this->imageService->delete($user->avatar);
            $updates['avatar'] = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                $this->imageService->delete($user->avatar);
            }
            $saved = $this->imageService->uploadAndConvert(
                $request->file('avatar'),
                'avatars',
                400,
                82,
                'avatar-' . (Str::slug($updates['name']) ?: 'user')
            );
            $updates['avatar'] = $saved['path'];
        }

        if (!empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        session([
            'admin_name'   => $user->name,
            'admin_avatar' => $user->avatar,
        ]);

        return back()->with('success', 'Profil & foto Anda berhasil diperbarui.');
    }

    /**
     * Simpan PIN 6 digit (bcrypt hash) ke database agar aktif di browser maupun PWA.
     */
    public function savePin(Request $request)
    {
        User::ensurePinSchema();
        $user = $this->currentAdminUser();
        abort_unless($user, 403);

        $validated = $request->validate([
            'pin' => ['required', 'digits:6'],
        ]);

        $user->update(['admin_pin_hash' => Hash::make($validated['pin'])]);

        return response()->json(['success' => true, 'message' => 'PIN 6 digit berhasil disimpan & tersinkron ke semua perangkat.']);
    }

    /**
     * Verifikasi PIN 6 digit dari database.
     */
    public function verifyPin(Request $request)
    {
        User::ensurePinSchema();
        $user = $this->currentAdminUser();
        abort_unless($user, 403);

        $validated = $request->validate([
            'pin' => ['required', 'digits:6'],
        ]);

        if (!$user->admin_pin_hash) {
            return response()->json(['success' => false, 'message' => 'PIN belum diatur.'], 422);
        }

        if (!Hash::check($validated['pin'], $user->admin_pin_hash)) {
            return response()->json(['success' => false, 'message' => 'PIN salah, coba lagi.'], 422);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Hapus PIN (saat reset / lupa PIN sebelum logout).
     */
    public function clearPin()
    {
        User::ensurePinSchema();
        $user = $this->currentAdminUser();
        if ($user) {
            $user->update(['admin_pin_hash' => null]);
        }

        return response()->json(['success' => true]);
    }

    private function currentAdminUser(): ?User
    {
        $userId = session('admin_id') ?: session('admin_user_id');
        if ($userId) {
            return User::find($userId);
        }

        $authUser = auth()->user();
        return $authUser instanceof User ? $authUser : null;
    }
}
