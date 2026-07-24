@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Universitas Terbuka Medan')

@section('admin-body')

@php
    // prepare chart data
    $categories = $kegiatans->groupBy('kategori')->map->count();
    $categoryLabels = $categories->keys()->toArray();
    $categoryCounts = array_values($categories->toArray());

    $months = $kegiatans->map(function($k){ return \Carbon\Carbon::parse($k->tanggal)->format('Y-m'); })->unique()->sort()->values()->toArray();
    $monthlyCounts = [];
    foreach($months as $m) {
        $monthlyCounts[] = $kegiatans->filter(function($k) use ($m){ return \Carbon\Carbon::parse($k->tanggal)->format('Y-m') === $m; })->count();
    }
@endphp

<div class="container py-5">
    <div class="row gy-4">
        <div class="col-12">
            <div class="card card-dashboard p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="fw-bold mb-2">Selamat datang di Dashboard Admin</h3>
                        <p class="text-muted mb-0">Kelola kegiatan, lihat ringkasan statistik, dan tambahkan konten baru untuk Universitas Terbuka Medan.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <button class="btn btn-admin-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Kegiatan</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card card-stats p-4 h-100">
                        <h6 class="text-muted mb-3">Total Kegiatan</h6>
                        <h2 class="fw-bold mb-0">{{ $kegiatans->count() }}</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats p-4 h-100">
                        <h6 class="text-muted mb-3">Kategori Tersedia</h6>
                        <p class="mb-0">{{ implode(', ', $categoryLabels ?: ['-']) }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats p-4 h-100">
                        <h6 class="text-muted mb-3">Sistem</h6>
                        <p class="mb-0">Monitoring &ring; Ringkasan data aktif</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="row g-3 align-items-stretch">
                <div class="col-lg-6">
                    <div class="card chart-card p-3 d-flex flex-column h-100">
                        <h6 class="mb-3">Distribusi Kategori Kegiatan</h6>
                        <div class="d-flex justify-content-end mb-2">
                            <a href="{{ route('admin.kegiatan.export') }}" class="btn btn-sm btn-outline-secondary me-2">Export CSV</a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center">
                            <canvas id="chartCategories" class="chart-canvas"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card chart-card p-3 d-flex flex-column h-100">
                        <h6 class="mb-3">Tren Kegiatan (per bulan)</h6>
                        <div class="d-flex justify-content-end mb-2">
                            <a href="{{ route('admin.kegiatan.export') }}" class="btn btn-sm btn-outline-secondary me-2">Export CSV</a>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center">
                            <canvas id="chartTrends" class="chart-canvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-dashboard p-4">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4 gap-3">
                    <div>
                        <h5 id="kegiatan" class="fw-bold mb-1">Daftar Kegiatan</h5>
                        <p class="text-muted mb-0">Perbarui data kegiatan yang tersedia di halaman utama.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-admin-secondary" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Kegiatan</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Judul Kegiatan</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kegiatans as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $row->judul }}</strong></td>
                                    <td><span class="badge bg-info text-dark">{{ $row->kategori }}</span></td>
                                    <td>{{ $row->tanggal }}</td>
                                    <td>{{ $row->lokasi }}</td>
                                    <td class="text-end">
                                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#previewModal{{ $row->id }}">Preview</button>
                                        <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $row->id }}">Edit</button>
                                        <form action="{{ route('admin.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title">Edit Kegiatan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <form method="POST" action="{{ route('admin.update', $row->id) }}" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Judul Kegiatan</label>
                                                        <input type="text" name="judul" value="{{ $row->judul }}" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Kategori</label>
                                                        <select name="kategori" class="form-select" required>
                                                            @foreach(['Seminar','Workshop','Lomba','Pelatihan'] as $opt)
                                                                <option value="{{ $opt }}" {{ $row->kategori === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal Pelaksanaan</label>
                                                        <input type="date" name="tanggal" value="{{ $row->tanggal }}" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Lokasi/Ruangan</label>
                                                        <input type="text" name="lokasi" value="{{ $row->lokasi }}" class="form-control" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Ganti Gambar (Kosongkan jika tidak ingin diubah)</label>
                                                        <input type="file" name="gambar_edit" class="form-control" accept="image/*">
                                                        <div class="mt-2">
                                                            <img src="{{ asset('uploads/' . $row->gambar) }}" height="80" class="rounded border mt-1" onerror="this.src='https://via.placeholder.com/80x80?text=No+Image';">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Deskripsi</label>
                                                        <textarea name="deskripsi" class="form-control" rows="4" required>{{ $row->deskripsi }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="submit" class="btn btn-admin-primary">Update</button>
                                                    <button type="button" class="btn btn-admin-secondary" data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card card-dashboard p-4 h-100">
                <h5 class="fw-bold mb-3">Ringkasan Cepat</h5>
                <div class="mb-3">
                    <p class="text-muted mb-1">Admin aktif</p>
                    <strong>{{ session('username') }}</strong>
                </div>
                <!--<div class="mb-3">
                    <p class="text-muted mb-1">Akses halaman publik</p>
                    <a href="{{ route('home') }}" class="text-decoration-none">Lihat website UT Medan</a>
                </div>-->
                <div class="mt-4">
                    <p class="text-muted mb-2">Tips cepat</p>
                    <ul class="list-unstyled mb-0 text-muted">
                        <li>• Gunakan gambar berkualitas saat menambahkan kegiatan.</li>
                        <li>• Pastikan deskripsi ringkas dan jelas.</li>
                        <li>• Perbarui kategori sesuai jenis event.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

                                <div class="modal fade" id="previewModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content rounded-4 shadow-lg">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title fw-bold">{{ $row->judul }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <img src="{{ asset('uploads/' . $row->gambar) }}" class="img-fluid rounded-4 mb-4" alt="Banner" onerror="this.src='https://via.placeholder.com/800x400?text=No+Image';">
                                                <div class="mb-3"><strong>Kategori:</strong> <span class="badge bg-info text-dark">{{ $row->kategori }}</span></div>
                                                <div class="mb-3"><strong>Tanggal:</strong> {{ $row->tanggal }}</div>
                                                <div class="mb-3"><strong>Lokasi:</strong> {{ $row->lokasi }}</div>
                                                <p style="white-space: pre-line;">{{ $row->deskripsi }}</p>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-admin-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Tambah Kegiatan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Kegiatan</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            @foreach(['Seminar','Workshop','Lomba','Pelatihan'] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi/Ruangan</label>
                        <input type="text" name="lokasi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar Banner Kegiatan</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-admin-primary">Simpan</button>
                    <button type="button" class="btn btn-admin-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        const catLabels = {!! json_encode($categoryLabels) !!};
        const catData = {!! json_encode($categoryCounts) !!};
        const months = {!! json_encode($months) !!};
        const monthData = {!! json_encode($monthlyCounts) !!};

        const ctx1 = document.getElementById('chartCategories');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'pie',
                data: {
                    labels: catLabels,
                    datasets: [{ data: catData, backgroundColor: ['#2563eb','#f59e0b','#10b981','#ef4444','#8b5cf6'] }]
                },
                options: { responsive: true }
            });
        }

        const ctx2 = document.getElementById('chartTrends');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{ label: 'Kegiatan', data: monthData, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.08)', tension: 0.3 }]
                },
                options: { responsive: true }
            });
        }
    })();
</script>
@endpush
