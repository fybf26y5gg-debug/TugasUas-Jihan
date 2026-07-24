@extends('layouts.app')

@section('title', 'Login - Universitas Terbuka Medan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-6 bg-primary text-white p-5 d-flex flex-column justify-content-center">
                        <div>
                            <div class="mb-3">
                                <span class="badge bg-white text-primary rounded-pill px-3 py-2">UT Medan</span>
                            </div>
                            <h3 class="fw-bold">Masuk ke Sistem Admin</h3>
                            <p class="text-white-75 mt-3">Kelola konten kampus, update informasi, dan pantau kegiatan UT Medan dengan antarmuka modern profesional.</p>
                        </div>
                    </div>
                    <div class="col-md-6 p-5">
                        <div class="mb-4">
                            <h4 class="fw-bold">Login Admin</h4>
                            <p class="text-muted mb-0">Masukkan username dan password untuk melanjutkan.</p>
                        </div>

                        @if($errors->has('login'))
                            <div class="alert alert-danger">{{ $errors->first('login') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login.action') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-admin-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
