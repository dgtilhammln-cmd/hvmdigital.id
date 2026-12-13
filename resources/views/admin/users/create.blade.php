@extends('layouts.admin')
@section('title', 'Tambah Akses')
@section('page-title', 'Tambah Akses Admin')

@section('content')
<div class="panel" style="max-width:920px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;margin-bottom:16px;">
            <div>
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
            </div>
            <div>
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" value="{{ old('username') }}" required>
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
            </div>
            <div>
                <label class="form-label">Role Akses</label>
                <select name="role" class="form-select" onchange="applyRolePreset(true)" required>
                    <option value="admin" {{ old('role', 'admin') == 'admin' ? 'selected' : '' }}>Admin (Akses Penuh)</option>
                    <option value="copywriter" {{ old('role') == 'copywriter' ? 'selected' : '' }}>Copywriter (Artikel &amp; Blog)</option>
                    <option value="magang" {{ old('role') == 'magang' ? 'selected' : '' }}>Magang / Intern (Draft Artikel &amp; MCP Terbatas)</option>
                </select>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" required>
            </div>
        </div>

        @include('admin.users._page_permissions', ['selectedPages' => $selectedPages])

        <div style="display:flex;gap:10px;">
            <button type="submit" class="btn-primary">Simpan Admin</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
