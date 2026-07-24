@extends('admin.layouts.app')

@section('title','Edit User - Dashboard Admin')

@section('admin-body')
<div class="container py-5">
    <div class="card p-4">
        <h4>Edit Pengguna</h4>
        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" value="{{ $user->username }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" value="{{ $user->email }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>admin</option>
                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>user</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                <input name="password" type="password" class="form-control">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-admin-primary">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-admin-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
