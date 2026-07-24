<div class="card p-3" style="border-radius:1rem;">
    <div class="mb-3 d-flex align-items-center gap-3">
        <img src="{{ asset('logo_kampus.png') }}" alt="logo" height="44" onerror="this.style.display='none'">
        <div>
            <div class="fw-bold">UT Medan</div>
            <small class="text-muted">Admin Panel</small>
        </div>
    </div>
    <div class="list-group list-group-flush">
        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>
        <a href="{{ route('admin.dashboard') }}#kegiatan" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Kegiatan</a>
        <a href="{{ route('logout') }}" class="list-group-item list-group-item-action text-danger">Keluar</a>
    </div>
</div>
