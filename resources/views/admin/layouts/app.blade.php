@extends('layouts.app')

@section('content')
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container navbar-inner align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('logo_kampus.png') }}" alt="Logo" height="44" class="rounded-3 bg-white" onerror="this.style.display='none'">
            <div>
                <div class="fw-bold">UT Medan Admin</div>
                <small class="text-muted">Sistem Manajemen Kegiatan</small>
            </div>
        </a>
        <button class="btn btn-light ms-3 d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
            <i class="bi bi-list"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">Halo, <strong>{{ session('username') }}</strong></span>
            <a href="{{ route('home') }}" class="btn btn-admin-secondary btn-sm">Lihat Website</a>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm">Keluar</a>
        </div>
    </div>
</nav>

<!-- Admin Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="adminSidebarLabel">Admin Menu</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-3">
        <div class="list-group list-group-flush">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action">Pengguna</a>
            <a href="{{ route('home') }}" class="list-group-item list-group-item-action">Lihat Website</a>
            <a href="{{ route('logout') }}" class="list-group-item list-group-item-action text-danger">Keluar</a>
        </div>
    </div>
</div>

@yield('admin-body')

@endsection
