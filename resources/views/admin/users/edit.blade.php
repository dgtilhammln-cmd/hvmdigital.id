@extends('layouts.admin')
@section('title', 'Edit Akses')
@section('page-title', 'Edit Akses Admin')

@section('content')
<div class="panel" style="max-width:920px;">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:16px;">
            <div>
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" value="{{ old('username', $user->username) }}" required>
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
                <label class="form-label">Role Akses</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                    <option value="copywriter" {{ old('role', $user->role) == 'copywriter' ? 'selected' : '' }}>Copywriter (Artikel &amp; Blog)</option>
                    <option value="magang" {{ old('role', $user->role) == 'magang' ? 'selected' : '' }}>Magang / Intern (Draft Artikel &amp; MCP Terbatas)</option>
                </select>
            </div>
        </div>

        @include('admin.users._page_permissions', ['selectedPages' => $selectedPages])

        <div style="margin-top:20px;border-top:1px solid #e5e7eb;padding-top:18px;margin-bottom:20px;">
            <div style="font-size:12px;color:#6b7280;margin-bottom:12px;">*Kosongkan password jika tidak ingin mengubah password.</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;">
                <div>
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input">
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>
            </div>
        </div>

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-primary">Update Admin</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
