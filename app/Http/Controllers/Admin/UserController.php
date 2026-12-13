<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        User::ensurePermissionsSchema();
        $users = User::whereIn('role', ['admin', 'copywriter', 'magang'])->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        User::ensurePermissionsSchema();
        $selectedPages = User::defaultPagesForRole(old('role', 'admin'));
        return view('admin.users.create', compact('selectedPages'));
    }

    public function store(Request $request)
    {
        User::ensurePermissionsSchema();

        $request->validate([
            'name'            => 'required|string|max:255',
            'username'        => 'required|string|max:255|unique:users',
            'email'           => 'required|string|email|max:255|unique:users',
            'password'        => 'required|string|min:6|confirmed',
            'role'            => 'required|in:admin,copywriter,magang',
            'allowed_pages'   => 'nullable|array',
            'allowed_pages.*' => 'string',
        ]);

        $validKeys = array_keys(User::adminPermissionCatalog());
        $allowedPages = array_values(array_intersect($validKeys, (array) $request->input('allowed_pages', [])));

        User::create([
            'name'          => $request->name,
            'username'      => $request->username,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => $request->role,
            'is_admin'      => true,
            'allowed_pages' => $allowedPages,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        User::ensurePermissionsSchema();
        $selectedPages = $user->resolvedAllowedPages();
        return view('admin.users.edit', compact('user', 'selectedPages'));
    }

    public function update(Request $request, User $user)
    {
        User::ensurePermissionsSchema();

        $request->validate([
            'name'            => 'required|string|max:255',
            'username'        => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email'           => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password'        => 'nullable|string|min:6|confirmed',
            'role'            => 'required|in:admin,copywriter,magang',
            'allowed_pages'   => 'nullable|array',
            'allowed_pages.*' => 'string',
        ]);

        $validKeys = array_keys(User::adminPermissionCatalog());
        $allowedPages = array_values(array_intersect($validKeys, (array) $request->input('allowed_pages', [])));

        // Cegah akun yang sedang aktif mengunci aksesnya sendiri ke halaman Akses Admin
        if ((int) $user->id === (int) session('admin_id') && !in_array('users', $allowedPages, true)) {
            $allowedPages[] = 'users';
        }

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->allowed_pages = $allowedPages;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Akses admin berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === session('admin_id')) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Admin berhasil dihapus.');
    }
}
