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

    private function currentAdminUser(): ?User
    {
        $userId = session('admin_user_id');
        if ($userId) {
            return User::find($userId);
        }

        $authUser = auth()->user();
        return $authUser instanceof User ? $authUser : null;
    }
}
