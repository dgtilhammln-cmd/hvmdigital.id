<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = $this->currentAdminUser();
        abort_unless($user, 403, 'Sesi akun tidak ditemukan.');

        return view('admin.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $this->currentAdminUser();
        abort_unless($user, 403, 'Sesi akun tidak ditemukan.');

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Role dan izin halaman sengaja TIDAK boleh diubah lewat profil sendiri.
        $updates = [
            'name'     => trim($validated['name']),
            'username' => !empty($validated['username']) ? trim($validated['username']) : null,
            'email'    => trim($validated['email']),
        ];

        if (!empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        session(['admin_name' => $user->name]);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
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
