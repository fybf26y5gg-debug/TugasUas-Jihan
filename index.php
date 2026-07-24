<?php
session_start();
include 'config.php';

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'Semua';
$kategori_clean = mysqli_real_escape_string($koneksi, $kategori);

if ($kategori !== 'Semua') {
    $query = "SELECT * FROM kegiatan WHERE kategori = '$kategori_clean' ORDER BY tanggal DESC";
} else {
    $query = "SELECT * FROM kegiatan ORDER BY tanggal DESC";
}

$result = mysqli_query($koneksi, $query);
$kategori_list = ['Semua', 'Seminar', 'Workshop', 'Lomba', 'Pelatihan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kegiatan & Agenda Kampus - Universitas Potensi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #1d4ed8;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text-primary: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }
        body {
            background: #f8fafc;
            color: var(--text-primary);
        }
        .navbar-custom {
            background: transparent;
            padding: 1rem 0 0;
        }
        .navbar-inner {
            background-color: var(--surface);
            border-radius: 1.75rem;
            border: 1px solid rgba(148, 163, 184, 0.16);
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            padding: 1rem 1.5rem;
            width: 100%;
        }
        .navbar-inner .navbar-brand {
            color: var(--text-primary);
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .navbar-inner .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            margin-right: 1rem;
        }
        .navbar-inner .nav-link.active,
        .navbar-inner .nav-link:hover {
            color: var(--brand) !important;
        }
        .navbar-inner .btn-admin-primary,
        .navbar-inner .btn-admin-secondary {
            border-radius: 999px;
        }
        .btn-admin-primary {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .btn-admin-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }
        .btn-admin-secondary {
            background-color: var(--surface-soft);
            color: var(--text-primary);
            border-color: #cbd5e1;
        }
        .bg-surface {
            background-color: var(--surface);
        }
        .hero-banner {
            background: linear-gradient(180deg, rgba(29, 78, 216, 0.9) 0%, rgba(15, 23, 42, 0.75) 100%), url('banner.jpg') no-repeat center center;
            background-size: cover;
            color: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            min-height: 440px;
        }
        .hero-banner h1 {
            font-size: clamp(2rem, 3.6vw, 3.5rem);
            letter-spacing: 0.04em;
            line-height: 1.05;
        }
        .hero-banner p {
            font-size: 1rem;
            max-width: 720px;
            opacity: 0.92;
        }
        .section-headline {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }
        .section-headline h2 {
            margin: 0;
            font-weight: 700;
        }
        .section-headline p {
            margin: 0;
            color: var(--text-muted);
        }
        .filter-pill {
            border-radius: 999px;
            padding: 0.8rem 1.8rem;
            font-weight: 600;
        }
        .filter-pill.active {
            background-color: var(--brand);
            color: #fff;
            border-color: var(--brand);
            box-shadow: 0 12px 24px rgba(29, 78, 216, 0.16);
        }
        .card-kegiatan {
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .card-kegiatan:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 46px rgba(15, 23, 42, 0.1);
        }
        .card-kegiatan .card-img-top {
            height: 210px;
            object-fit: cover;
        }
        .card-kegiatan .badge {
            border-radius: 999px;
            font-size: 0.8rem;
        }
        .card-kegiatan .btn {
            border-radius: 999px;
        }
        .footer-portal {
            background: #0f172a;
            color: #e2e8f0;
            padding: 2rem 0;
        }
        .footer-portal a {
            color: #93c5fd;
            text-decoration: none;
        }
        .footer-portal a:hover {
            text-decoration: underline;
        }
        @media (max-width: 991.98px) {
            .navbar-inner {
                padding: 1rem;
            }
            .navbar-inner .nav-link {
                margin-right: 0.5rem;
            }
            .section-headline {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container navbar-inner align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
            <img src="logo_kampus.png" alt="Logo" height="44" class="rounded-3 bg-surface" onerror="this.style.display='none'">
            <div>
                <div class="fw-bold">Universitas Potensi Utama</div>
                <small class="text-muted">Portal Kegiatan & Agenda Kampus</small>
            </div>
        </a>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto me-3 mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <span class="text-muted small">Halo, <b><?= htmlspecialchars($_SESSION['username']); ?></b></span>
                    <a href="admin.php" class="btn btn-admin-secondary btn-sm">Dashboard</a>
                    <a href="logout.php" class="btn btn-admin-primary btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-admin-primary btn-sm">
                        <i class="bi bi-shield-lock me-1"></i> Mode Admin
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main>
    <section id="beranda" class="hero-banner text-white mb-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-white text-primary mb-3 py-2 px-3 rounded-pill">Website Resmi</span>
                    <h1 class="display-5 fw-bold">Sistem Informasi Kegiatan Kampus</h1>
                    <p class="lead text-white-75 mt-4">Temukan informasi terbaru tentang seminar, workshop, lomba, dan pelatihan yang diselenggarakan oleh Universitas Potensi Utama.</p>
                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="#kegiatan" class="btn btn-admin-primary btn-lg">Lihat Kegiatan</a>
                        <a href="#kontak" class="btn btn-admin-secondary btn-lg">Hubungi Kami</a>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1 mt-5 mt-lg-0">
                    <div class="card border-0 shadow-lg rounded-4 p-4 bg-white text-dark">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-surface p-3 rounded-4 shadow-sm">
                                <i class="bi bi-calendar3-check text-primary fs-2"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Agenda Terbaru</h5>
                                <p class="mb-0 text-muted">Dapatkan update program kampus terpilih setiap minggu.</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 bg-surface rounded-4 text-center">
                                    <h3 class="mb-1 text-primary">120+</h3>
                                    <p class="mb-0 small text-muted">Kegiatan</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-surface rounded-4 text-center">
                                    <h3 class="mb-1 text-primary">5</h3>
                                    <p class="mb-0 small text-muted">Kategori</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kegiatan" class="pb-5">
        <div class="container">
            <div class="section-headline">
                <div>
                    <h2>Daftar Kegiatan</h2>
                    <p>Lihat semua event kampus yang tersedia dan pilih berdasarkan kategori.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <?php foreach ($kategori_list as $kat): 
                    $isActive = ($kategori === $kat) ? 'active btn-admin-primary text-white' : 'btn-admin-secondary text-dark';
                ?>
                    <a href="index.php?kategori=<?= urlencode($kat); ?>#kegiatan" class="btn filter-pill <?= $isActive; ?>"><?= $kat; ?></a>
                <?php endforeach; ?>
            </div>
            <div class="row g-4">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card card-kegiatan h-100 shadow-sm">
                                <img src="uploads/<?= !empty($row['gambar']) ? htmlspecialchars($row['gambar']) : 'default.jpg'; ?>" class="card-img-top" alt="Gambar Kegiatan" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-3 d-flex justify-content-between align-items-center">
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2"><?= htmlspecialchars($row['kategori']); ?></span>
                                        <small class="text-muted"><?= date('d M Y', strtotime($row['tanggal'])); ?></small>
                                    </div>
                                    <h5 class="card-title fw-bold mb-3"><?= htmlspecialchars($row['judul']); ?></h5>
                                    <p class="card-text text-muted mb-4"><?= htmlspecialchars(substr($row['deskripsi'], 0, 120)); ?><?= strlen($row['deskripsi']) > 120 ? '...' : ''; ?></p>
                                    <div class="mt-auto">
                                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['lokasi']); ?></p>
                                        <button class="btn btn-outline-primary btn-sm w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id']; ?>">Lihat Detail</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="detailModal<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 shadow-lg">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold"><?= htmlspecialchars($row['judul']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="uploads/<?= !empty($row['gambar']) ? htmlspecialchars($row['gambar']) : 'default.jpg'; ?>" class="img-fluid rounded-4 mb-4" alt="Banner Kegiatan" onerror="this.src='https://via.placeholder.com/800x400?text=No+Image';">
                                        <div class="d-flex flex-wrap gap-3 mb-3">
                                            <span class="badge bg-info text-dark rounded-pill px-3 py-2"><?= htmlspecialchars($row['kategori']); ?></span>
                                            <span class="text-muted"><i class="bi bi-calendar-event me-1"></i><?= date('d F Y', strtotime($row['tanggal'])); ?></span>
                                            <span class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['lokasi']); ?></span>
                                        </div>
                                        <p class="text-muted" style="white-space: pre-line;"><?= htmlspecialchars($row['deskripsi']); ?></p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-secondary rounded-4 shadow-sm" role="alert">
                            Belum ada kegiatan untuk kategori <strong>"<?= htmlspecialchars($kategori); ?>"</strong>. Kembali ke <a href="index.php">semua kegiatan</a> untuk melihat daftar lengkap.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-5 bg-surface">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 shadow-sm bg-white">
                        <h3 class="fw-bold">Tentang Universitas Potensi Utama</h3>
                        <p class="text-muted">Universitas Potensi Utama merupakan pusat pendidikan yang aktif menyelenggarakan kegiatan akademik dan ekstrakurikuler untuk mendukung perkembangan kemampuan mahasiswa.</p>
                        <ul class="list-unstyled text-muted">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Beragam kegiatan untuk meningkatkan kompetensi</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Fasilitas kampus modern dan berkelas</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Supportive community dan jejaring profesional</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-4 rounded-4 shadow-sm bg-white text-center">
                                <h4 class="mb-1 text-primary">98%</h4>
                                <p class="mb-0 text-muted small">Peserta Puas</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-4 rounded-4 shadow-sm bg-white text-center">
                                <h4 class="mb-1 text-primary">24+</h4>
                                <p class="mb-0 text-muted small">Program Aktif</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-4 rounded-4 shadow-sm bg-white">
                                <h5 class="fw-bold">Kenapa bergabung?</h5>
                                <p class="text-muted mb-0">Kami menyediakan kegiatan yang dirancang untuk meningkatkan keterampilan kepemimpinan, jaringan, dan peluang karir bagi mahasiswa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer id="kontak" class="footer-portal">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold">Hubungi Kami</h5>
                <p class="mb-2">Universitas Potensi Utama &middot; Kampus Utama, Jalan Pendidikan No. 1</p>
                <p class="mb-0 text-muted">Email: info@potensi-utama.ac.id | Telepon: (021) 1234-5678</p>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <a href="#" class="d-inline-block me-3"><i class="bi bi-twitter fs-4"></i></a>
                <a href="#" class="d-inline-block me-3"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="d-inline-block"><i class="bi bi-instagram fs-4"></i></a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
